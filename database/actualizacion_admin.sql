-- EmpleaTec 2.0 - Creación del rol administrador
-- Este archivo NO elimina datos existentes.
-- Importe este archivo dentro de la base de datos que ya utiliza el proyecto.

SET NAMES utf8mb4;
START TRANSACTION;

SET @admin_email = 'admin@empleatec.local';
SET @admin_password = 'EmpleaTec2026!';
SET @admin_member_no = 'AD000000001';

-- Si ya existe una cuenta con ese correo, se convierte en administrador.
UPDATE tbl_users
SET role = 'admin'
WHERE email = @admin_email;

-- Si no existe, se crea una cuenta administradora inicial.
INSERT INTO tbl_users (
    first_name,
    last_name,
    gender,
    bdate,
    bmonth,
    byear,
    email,
    education,
    title,
    city,
    street,
    zip,
    country,
    phone,
    about,
    avatar,
    services,
    expertise,
    people,
    last_login,
    role,
    website,
    login,
    member_no
)
SELECT
    'Administrador',
    'EmpleaTec',
    '-',
    '-',
    '-',
    '-',
    @admin_email,
    '-',
    'Administración del sistema',
    'Cayambe',
    '-',
    '-',
    'Ecuador',
    '-',
    'Cuenta destinada a la supervisión de postulantes, empresas y ofertas laborales.',
    NULL,
    NULL,
    NULL,
    '-',
    'Cuenta creada por actualización',
    'admin',
    '-',
    MD5(@admin_password),
    @admin_member_no
WHERE NOT EXISTS (
    SELECT 1 FROM tbl_users WHERE email = @admin_email
)
AND NOT EXISTS (
    SELECT 1 FROM tbl_users WHERE member_no = @admin_member_no
);

COMMIT;

-- Credenciales iniciales:
-- Correo: admin@empleatec.local
-- Contraseña: EmpleaTec2026!
-- Cambie la contraseña inmediatamente desde Administración > Contraseña.
