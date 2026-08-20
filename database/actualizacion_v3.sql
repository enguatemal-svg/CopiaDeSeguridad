-- EmpleaTec v3 - migración incremental
-- Ejecutar sobre la base ACTUAL. No recrea tablas ni elimina cuentas.
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- 1) Normalización de correos para que la validación de duplicados sea consistente.
UPDATE tbl_users SET email = LOWER(TRIM(email)) WHERE email IS NOT NULL;

-- Agregar índice UNIQUE al correo solo si actualmente no existen duplicados.
SET @email_dups := (
    SELECT COUNT(*) FROM (
        SELECT LOWER(TRIM(email)) correo
        FROM tbl_users
        WHERE email IS NOT NULL
        GROUP BY LOWER(TRIM(email))
        HAVING COUNT(*) > 1
    ) d
);
SET @email_index := (
    SELECT COUNT(*) FROM information_schema.statistics
    WHERE table_schema = DATABASE() AND table_name = 'tbl_users' AND column_name = 'email' AND non_unique = 0
);
SET @sql_email := IF(@email_dups = 0 AND @email_index = 0,
    'ALTER TABLE tbl_users ADD UNIQUE KEY uk_tbl_users_email (email)',
    'SELECT ''Índice de correo no agregado: ya existe o hay correos duplicados que deben revisarse'' AS aviso'
);
PREPARE stmt_email FROM @sql_email;
EXECUTE stmt_email;
DEALLOCATE PREPARE stmt_email;

-- 2) Terminología visible en español para modalidades laborales.
UPDATE tbl_jobs SET type = 'Tiempo completo' WHERE LOWER(TRIM(type)) IN ('full-time','full time');
UPDATE tbl_jobs SET type = 'Medio tiempo' WHERE LOWER(TRIM(type)) IN ('part-time','part time');
UPDATE tbl_jobs SET type = 'Trabajo independiente' WHERE LOWER(TRIM(type)) = 'freelance';
UPDATE tbl_jobs SET type = 'Temporal' WHERE LOWER(TRIM(type)) = 'temporary';
UPDATE tbl_jobs SET type = 'Prácticas / pasantía' WHERE LOWER(TRIM(type)) IN ('internship','intern');
UPDATE tbl_jobs SET type = 'Remoto' WHERE LOWER(TRIM(type)) = 'remote';

-- 3) Niveles académicos antiguos: conservar significado mostrado por la interfaz anterior, pero en español.
UPDATE tbl_academic_qualification SET level = 'Primaria' WHERE level = 'Advanced Diploma';
UPDATE tbl_academic_qualification SET level = 'Secundaria' WHERE level = 'Advanced Level (ACSE)';
UPDATE tbl_academic_qualification SET level = 'Técnico/Tecnológico' WHERE level = 'Certificate';
UPDATE tbl_academic_qualification SET level = 'Grado' WHERE level = 'Degree';
UPDATE tbl_academic_qualification SET level = 'Posgrado' WHERE level = 'Diploma';
UPDATE tbl_academic_qualification SET level = 'Maestría' WHERE level IN ('Master Degree','Master Grado');
UPDATE tbl_academic_qualification SET level = 'Doctorado' WHERE level = 'PHD-Doctorado';

-- 4) Evitar postulaciones duplicadas. Se conserva el registro más antiguo de cada combinación.
DELETE a1 FROM tbl_job_applications a1
INNER JOIN tbl_job_applications a2
  ON a1.member_no = a2.member_no
 AND a1.job_id = a2.job_id
 AND a1.id > a2.id;
SET @app_index := (
    SELECT COUNT(*) FROM information_schema.statistics
    WHERE table_schema = DATABASE() AND table_name = 'tbl_job_applications' AND index_name = 'uk_application_member_job'
);
SET @sql_app := IF(@app_index = 0,
    'ALTER TABLE tbl_job_applications ADD UNIQUE KEY uk_application_member_job (member_no, job_id)',
    'SELECT ''Índice de postulaciones ya existe'' AS aviso'
);
PREPARE stmt_app FROM @sql_app;
EXECUTE stmt_app;
DEALLOCATE PREPARE stmt_app;

-- 5) Traducir mensajes principales del sistema cuando existen esos códigos.
UPDATE tbl_alerts SET description='Registro completado correctamente' WHERE code='1123';
UPDATE tbl_alerts SET description='No fue posible completar la solicitud' WHERE code='4568';
UPDATE tbl_alerts SET description='Este correo ya fue registrado' WHERE code='0927';
UPDATE tbl_alerts SET description='Correo o contraseña incorrectos' WHERE code='0346';
UPDATE tbl_alerts SET description='Perfil actualizado correctamente' WHERE code='9837';
UPDATE tbl_alerts SET description='Contraseña actualizada correctamente' WHERE code='9564';
UPDATE tbl_alerts SET description='Oferta publicada correctamente' WHERE code='9843';

-- 6) Sustituir el texto de ejemplo inglés en perfiles que nunca fueron completados.
UPDATE tbl_users SET title='Carrera / título por completar'
WHERE role='employee' AND TRIM(title) IN ('Your professional','Your Profession','-','');

SET FOREIGN_KEY_CHECKS = 1;
