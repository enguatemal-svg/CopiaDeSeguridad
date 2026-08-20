-- EmpleaTec V3.2 - Experiencia de usuario
-- Migración incremental. NO borra cuentas, empresas, vacantes ni postulaciones.
SET NAMES utf8mb4;

-- Estado visible de cada postulación.
SET @status_col := (
    SELECT COUNT(*) FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'tbl_job_applications'
      AND column_name = 'status'
);
SET @sql_status := IF(
    @status_col = 0,
    "ALTER TABLE tbl_job_applications ADD COLUMN status VARCHAR(30) NOT NULL DEFAULT 'Enviada' AFTER application_date",
    "SELECT 'La columna status ya existe' AS aviso"
);
PREPARE stmt_status FROM @sql_status;
EXECUTE stmt_status;
DEALLOCATE PREPARE stmt_status;

SET @status_date_col := (
    SELECT COUNT(*) FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'tbl_job_applications'
      AND column_name = 'status_updated_at'
);
SET @sql_status_date := IF(
    @status_date_col = 0,
    "ALTER TABLE tbl_job_applications ADD COLUMN status_updated_at DATETIME NULL AFTER status",
    "SELECT 'La columna status_updated_at ya existe' AS aviso"
);
PREPARE stmt_status_date FROM @sql_status_date;
EXECUTE stmt_status_date;
DEALLOCATE PREPARE stmt_status_date;

UPDATE tbl_job_applications
SET status = 'Enviada'
WHERE status IS NULL OR TRIM(status) = '';

-- Traducciones de mensajes heredados que todavía pueden existir en bases antiguas.
UPDATE tbl_alerts SET description='Certificación agregada correctamente' WHERE code='2305';
UPDATE tbl_alerts SET description='Certificación eliminada correctamente' WHERE code='0521';
UPDATE tbl_alerts SET description='Idioma agregado correctamente' WHERE code='9367';
UPDATE tbl_alerts SET description='Idioma eliminado correctamente' WHERE code='0591';
UPDATE tbl_alerts SET description='Idioma actualizado correctamente' WHERE code='8763';
UPDATE tbl_alerts SET description='Certificación actualizada correctamente' WHERE code='6734';
UPDATE tbl_alerts SET description='Curso o taller agregado correctamente' WHERE code='1964';
UPDATE tbl_alerts SET description='Experiencia laboral agregada correctamente' WHERE code='9210';
UPDATE tbl_alerts SET description='Experiencia laboral actualizada correctamente' WHERE code='9215';
UPDATE tbl_alerts SET description='Experiencia laboral eliminada correctamente' WHERE code='0593';
UPDATE tbl_alerts SET description='Curso o taller eliminado correctamente' WHERE code='9522';
UPDATE tbl_alerts SET description='Registro académico agregado correctamente' WHERE code='2303';
UPDATE tbl_alerts SET description='Registro académico eliminado correctamente' WHERE code='1521';
UPDATE tbl_alerts SET description='Registro académico actualizado correctamente' WHERE code='3214';
UPDATE tbl_alerts SET description='Referencia agregada correctamente' WHERE code='2380';
UPDATE tbl_alerts SET description='Referencia actualizada correctamente' WHERE code='7642';
UPDATE tbl_alerts SET description='Vacante eliminada correctamente' WHERE code='0173';
UPDATE tbl_alerts SET description='Vacante actualizada correctamente' WHERE code='0369';
UPDATE tbl_alerts SET description='No fue posible enviar el mensaje' WHERE code='2974';
UPDATE tbl_alerts SET description='Mensaje enviado correctamente' WHERE code='5634';
UPDATE tbl_alerts SET description='Contraseña cambiada correctamente' WHERE code='3091';
UPDATE tbl_alerts SET description='No fue posible actualizar la contraseña' WHERE code='3591';
UPDATE tbl_alerts SET description='El certificado debe pesar como máximo 1 MB' WHERE code='2290';
UPDATE tbl_alerts SET description='El documento académico debe pesar como máximo 1 MB' WHERE code='2490';
UPDATE tbl_alerts SET description='Curso o taller actualizado correctamente' WHERE code='5790';
UPDATE tbl_alerts SET description='La imagen debe pesar como máximo 1 MB' WHERE code='3478';
UPDATE tbl_alerts SET description='Documento adjunto agregado correctamente' WHERE code='6789';
UPDATE tbl_alerts SET description='Documento adjunto eliminado correctamente' WHERE code='6784';
UPDATE tbl_alerts SET description='Documento adjunto actualizado correctamente' WHERE code='7764';
UPDATE tbl_alerts SET description='Referencia eliminada correctamente' WHERE code='9517';
