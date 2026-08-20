-- EmpleaTec v3 - verificación NO destructiva antes de aplicar la migración
-- Este archivo solo consulta información; no modifica la base de datos.

SELECT 'Usuarios' AS dato, COUNT(*) AS cantidad FROM tbl_users
UNION ALL SELECT 'Vacantes', COUNT(*) FROM tbl_jobs
UNION ALL SELECT 'Postulaciones', COUNT(*) FROM tbl_job_applications
UNION ALL SELECT 'Empresas', COUNT(*) FROM tbl_users WHERE role='employer'
UNION ALL SELECT 'Postulantes', COUNT(*) FROM tbl_users WHERE role='employee';

-- Correos duplicados que conviene revisar.
SELECT LOWER(TRIM(email)) AS correo, COUNT(*) AS cantidad
FROM tbl_users
WHERE email IS NOT NULL
GROUP BY LOWER(TRIM(email))
HAVING COUNT(*) > 1;

-- Postulaciones duplicadas a una misma vacante.
SELECT member_no, job_id, COUNT(*) AS cantidad
FROM tbl_job_applications
GROUP BY member_no, job_id
HAVING COUNT(*) > 1;
