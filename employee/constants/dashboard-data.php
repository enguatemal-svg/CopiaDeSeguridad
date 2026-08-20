<?php
require_once __DIR__ . '/../../constants/db_config.php';
require_once __DIR__ . '/../../constants/ui_helpers.php';

$employeeDashboard = [
    'profile_pct' => 0,
    'profile_items' => [],
    'applications' => 0,
    'companies' => 0,
    'recommended_count' => 0,
    'recommended_jobs' => [],
    'recommendation_mode' => 'latest',
    'recent_applications' => [],
    'status_column' => false,
    'error' => '',
];

try {
    $dashConn = new PDO(
        "mysql:host={$servername};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $countFor = function ($table) use ($dashConn, $myid) {
        $stmt = $dashConn->prepare("SELECT COUNT(*) FROM {$table} WHERE member_no = :member");
        $stmt->execute([':member' => $myid]);
        return (int)$stmt->fetchColumn();
    };

    $academicCount = $countFor('tbl_academic_qualification');
    $experienceCount = $countFor('tbl_experience');
    $languageCount = $countFor('tbl_language');

    try {
        $qualificationCount = $countFor('tbl_professional_qualification');
    } catch (PDOException $e) {
        $qualificationCount = 0;
    }

    $mainDataComplete = (
        et_clean_value($myfname) !== '' &&
        et_clean_value($mylname) !== '' &&
        et_clean_value($myemail) !== '' &&
        et_clean_value($myphone) !== '' &&
        et_clean_value($mycity) !== '' &&
        et_clean_value($mycountry) !== ''
    );

    $employeeDashboard['profile_items'] = [
        ['label' => 'Datos personales', 'done' => $mainDataComplete, 'url' => './'],
        ['label' => 'Carrera y situación académica', 'done' => et_clean_value($mytitle) !== '' && et_clean_value($myedu) !== '', 'url' => './'],
        ['label' => 'Presentación profesional', 'done' => et_clean_value($mydesc) !== '', 'url' => './'],
        ['label' => 'Fotografía de perfil', 'done' => !empty($myavatar), 'url' => './'],
        ['label' => 'Educación', 'done' => $academicCount > 0, 'url' => 'academic.php'],
        ['label' => 'Experiencia laboral', 'done' => $experienceCount > 0, 'url' => 'experience.php'],
        ['label' => 'Idiomas', 'done' => $languageCount > 0, 'url' => 'language.php'],
        ['label' => 'Certificaciones', 'done' => $qualificationCount > 0, 'url' => 'qualifications.php'],
    ];

    $doneCount = 0;
    foreach ($employeeDashboard['profile_items'] as $item) {
        if ($item['done']) $doneCount++;
    }
    $employeeDashboard['profile_pct'] = (int)round(($doneCount / count($employeeDashboard['profile_items'])) * 100);

    $stmt = $dashConn->prepare('SELECT COUNT(*) FROM tbl_job_applications WHERE member_no = :member');
    $stmt->execute([':member' => $myid]);
    $employeeDashboard['applications'] = (int)$stmt->fetchColumn();
    $employeeDashboard['companies'] = (int)$dashConn->query("SELECT COUNT(*) FROM tbl_users WHERE role='employer'")->fetchColumn();

    $statusCheck = $dashConn->query("SHOW COLUMNS FROM tbl_job_applications LIKE 'status'");
    $employeeDashboard['status_column'] = (bool)$statusCheck->fetch();
    $statusSql = $employeeDashboard['status_column']
        ? "COALESCE(NULLIF(a.status,''),'Enviada') AS application_status"
        : "'Enviada' AS application_status";

    $recent = $dashConn->prepare(
        "SELECT a.job_id,a.application_date,{$statusSql},j.title,j.city,j.type,j.category,
                u.first_name AS company_name
         FROM tbl_job_applications a
         INNER JOIN tbl_jobs j ON j.job_id=a.job_id
         LEFT JOIN tbl_users u ON u.member_no=j.company
         WHERE a.member_no=:member
         ORDER BY a.id DESC LIMIT 4"
    );
    $recent->execute([':member' => $myid]);
    $employeeDashboard['recent_applications'] = $recent->fetchAll();

    $patterns = et_career_category_patterns($mytitle);
    $whereParts = [];
    $params = [':member' => $myid];
    foreach ($patterns as $idx => $pattern) {
        $key = ':career' . $idx;
        $whereParts[] = "j.category LIKE {$key}";
        $params[$key] = $pattern;
    }

    if ($whereParts) {
        $careerWhere = '(' . implode(' OR ', $whereParts) . ')';
        $countSql = "SELECT COUNT(*) FROM tbl_jobs j
                     WHERE {$careerWhere}
                       AND NOT EXISTS (
                         SELECT 1 FROM tbl_job_applications a
                         WHERE a.job_id=j.job_id AND a.member_no=:member
                       )";
        $countStmt = $dashConn->prepare($countSql);
        $countStmt->execute($params);
        $employeeDashboard['recommended_count'] = (int)$countStmt->fetchColumn();

        $recSql = "SELECT j.job_id,j.title,j.city,j.category,j.type,j.closing_date,
                          u.first_name AS company_name,u.avatar AS company_logo
                   FROM tbl_jobs j
                   LEFT JOIN tbl_users u ON u.member_no=j.company
                   WHERE {$careerWhere}
                     AND NOT EXISTS (
                       SELECT 1 FROM tbl_job_applications a
                       WHERE a.job_id=j.job_id AND a.member_no=:member
                     )
                   ORDER BY j.enc_id DESC LIMIT 4";
        $recStmt = $dashConn->prepare($recSql);
        $recStmt->execute($params);
        $employeeDashboard['recommended_jobs'] = $recStmt->fetchAll();
        if ($employeeDashboard['recommended_jobs']) $employeeDashboard['recommendation_mode'] = 'career';
    }

    if (!$employeeDashboard['recommended_jobs']) {
        $fallback = $dashConn->prepare(
            "SELECT j.job_id,j.title,j.city,j.category,j.type,j.closing_date,
                    u.first_name AS company_name,u.avatar AS company_logo
             FROM tbl_jobs j
             LEFT JOIN tbl_users u ON u.member_no=j.company
             WHERE NOT EXISTS (
               SELECT 1 FROM tbl_job_applications a
               WHERE a.job_id=j.job_id AND a.member_no=:member
             )
             ORDER BY j.enc_id DESC LIMIT 4"
        );
        $fallback->execute([':member' => $myid]);
        $employeeDashboard['recommended_jobs'] = $fallback->fetchAll();
        if ($employeeDashboard['recommended_count'] === 0) {
            $employeeDashboard['recommended_count'] = count($employeeDashboard['recommended_jobs']);
        }
    }
} catch (PDOException $e) {
    $employeeDashboard['error'] = 'No se pudo cargar el resumen del perfil. El formulario principal continúa disponible.';
}
?>
