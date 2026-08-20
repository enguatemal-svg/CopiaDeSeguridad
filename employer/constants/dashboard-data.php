<?php
require_once __DIR__ . '/../../constants/db_config.php';
require_once __DIR__ . '/../../constants/ui_helpers.php';

$employerDashboard = [
    'profile_pct' => 0,
    'profile_items' => [],
    'jobs' => 0,
    'applications' => 0,
    'unique_applicants' => 0,
    'recent_applicants' => [],
    'recent_jobs' => [],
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

    $employerDashboard['profile_items'] = [
        ['label' => 'Nombre y rubro', 'done' => et_clean_value($compname) !== '' && et_clean_value($comptype) !== '', 'url' => './'],
        ['label' => 'Correo y teléfono', 'done' => et_clean_value($mymail) !== '' && et_clean_value($myphone) !== '', 'url' => './'],
        ['label' => 'Ubicación', 'done' => et_clean_value($city) !== '' && et_clean_value($country) !== '', 'url' => './'],
        ['label' => 'Descripción de la empresa', 'done' => et_clean_value($desc) !== '', 'url' => './'],
        ['label' => 'Número de colaboradores', 'done' => et_clean_value($mypeople) !== '', 'url' => './'],
        ['label' => 'Año de establecimiento', 'done' => et_clean_value($esta) !== '', 'url' => './'],
        ['label' => 'Sitio web', 'done' => et_clean_value($myweb) !== '', 'url' => './'],
        ['label' => 'Logotipo', 'done' => !empty($logo), 'url' => './'],
    ];
    $doneCount = 0;
    foreach ($employerDashboard['profile_items'] as $item) {
        if ($item['done']) $doneCount++;
    }
    $employerDashboard['profile_pct'] = (int)round(($doneCount / count($employerDashboard['profile_items'])) * 100);

    $jobsStmt = $dashConn->prepare('SELECT COUNT(*) FROM tbl_jobs WHERE company=:company');
    $jobsStmt->execute([':company' => $myid]);
    $employerDashboard['jobs'] = (int)$jobsStmt->fetchColumn();

    $appsStmt = $dashConn->prepare(
        'SELECT COUNT(*) FROM tbl_job_applications a INNER JOIN tbl_jobs j ON j.job_id=a.job_id WHERE j.company=:company'
    );
    $appsStmt->execute([':company' => $myid]);
    $employerDashboard['applications'] = (int)$appsStmt->fetchColumn();

    $uniqueStmt = $dashConn->prepare(
        'SELECT COUNT(DISTINCT a.member_no) FROM tbl_job_applications a INNER JOIN tbl_jobs j ON j.job_id=a.job_id WHERE j.company=:company'
    );
    $uniqueStmt->execute([':company' => $myid]);
    $employerDashboard['unique_applicants'] = (int)$uniqueStmt->fetchColumn();

    $statusCheck = $dashConn->query("SHOW COLUMNS FROM tbl_job_applications LIKE 'status'");
    $employerDashboard['status_column'] = (bool)$statusCheck->fetch();
    $statusSql = $employerDashboard['status_column']
        ? "COALESCE(NULLIF(a.status,''),'Enviada') AS application_status"
        : "'Enviada' AS application_status";

    $recentApplicants = $dashConn->prepare(
        "SELECT a.id AS application_id,a.application_date,{$statusSql},j.job_id,j.title AS job_title,
                u.member_no,u.first_name,u.last_name,u.title AS career,u.avatar
         FROM tbl_job_applications a
         INNER JOIN tbl_jobs j ON j.job_id=a.job_id
         INNER JOIN tbl_users u ON u.member_no=a.member_no AND u.role='employee'
         WHERE j.company=:company
         ORDER BY a.id DESC LIMIT 5"
    );
    $recentApplicants->execute([':company' => $myid]);
    $employerDashboard['recent_applicants'] = $recentApplicants->fetchAll();

    $recentJobs = $dashConn->prepare(
        "SELECT j.job_id,j.title,j.type,j.city,j.closing_date,
                (SELECT COUNT(*) FROM tbl_job_applications a WHERE a.job_id=j.job_id) AS applicant_count
         FROM tbl_jobs j
         WHERE j.company=:company
         ORDER BY j.enc_id DESC LIMIT 4"
    );
    $recentJobs->execute([':company' => $myid]);
    $employerDashboard['recent_jobs'] = $recentJobs->fetchAll();
} catch (PDOException $e) {
    $employerDashboard['error'] = 'No se pudo cargar el resumen de la empresa. El formulario principal continúa disponible.';
}
?>
