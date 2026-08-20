-- =============================================================
-- EMPLEATEC - BASE REPARADA (CONSERVA DATOS, SIN ARCHIVOS BINARIOS)
-- =============================================================
-- Conserva usuarios, ofertas, postulaciones y datos de texto.
-- Los avatares, certificados y adjuntos del respaldo antiguo se dejan vacíos
-- para evitar el error #2006 MySQL server has gone away.
-- Base esperada por constants/db_config.php: empleatec

CREATE DATABASE IF NOT EXISTS `empleatec`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `empleatec`;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 11-11-2024 a las 03:56:56
-- Versión del servidor: 8.3.0
-- Versión de PHP: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `empleatec`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_academic_qualification`
--

DROP TABLE IF EXISTS `tbl_academic_qualification`;
CREATE TABLE IF NOT EXISTS `tbl_academic_qualification` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_no` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL,
  `timeframe` varchar(255) NOT NULL,
  `certificate` longblob NOT NULL,
  `transcript` longblob NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_academic_qualification`
--

INSERT INTO `tbl_academic_qualification` (`id`, `member_no`, `country`, `institution`, `course`, `level`, `timeframe`, `certificate`, `transcript`) VALUES
(5, 'EM073265743', 'Ecuador', 'Instituto Tecnologico Superior Gran Colombia', 'Contabilidad ', 'Certificate', '2016-2020', X'', '');
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_alerts`
--

DROP TABLE IF EXISTS `tbl_alerts`;
CREATE TABLE IF NOT EXISTS `tbl_alerts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_alerts`
--

INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(1, '1123', 'You have been registered successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(2, '4568', 'Unknown error occurred while performing your request', 'danger');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(3, '0927', 'Email address is already registered', 'warning');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(4, '0346', 'Invalid email or password', 'danger');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(5, '9837', 'Your profile have been updated successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(6, '9564', 'Password updated successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(9, '2305', 'Professional qualification was added successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(11, '0521', 'Qualification was deleted successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(13, '9367', 'language have been added', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(14, '0591', 'Language was deleted successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(15, '8763', 'Language have been updated', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(16, '6734', 'Professional qualification was updated', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(17, '9843', 'Your job advertise have been posted successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(18, '1964', 'Training / Workshop have been added successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(20, '9210', 'working experience have been added', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(22, '9215', 'working experience updated successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(24, '0593', 'working experience was deleted', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(26, '9522', 'Training / workshop record have been deleted', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(28, '2303', 'Academic qualification have been added successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(30, '1521', 'Academic qualification was deleted', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(32, '3214', 'Academic qualification have been updated', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(34, '2380', 'Referee was added successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(36, '7642', 'Referee information have been updated', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(38, '0173', 'Job Ad have been deleted', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(40, '0369', 'Job Ad has been updated successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(42, '2974', 'An error occurred while sending your message', 'danger');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(43, '5634', 'Your message was sent successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(44, '3091', 'You have successfully changed your password', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(45, '3591', 'An error occurred while updating your password', 'danger');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(46, '2290', 'Your certificate size must be less or equal to <strong>1MB</strong>', 'warning');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(47, '2490', 'Your transcript size must be less or equal to <strong>1MB</strong>', 'warning');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(48, '5790', 'Training information was updated', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(50, '3478', 'Your image size must be less or equal to <strong>1MB</strong>', 'warning');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(51, '6789', 'Attachment was added successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(53, '6784', 'Attachment was deleted successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(55, '7764', 'Attachment was updated successfully', 'success');
INSERT INTO `tbl_alerts` (`id`, `code`, `description`, `type`) VALUES
(57, '9517', 'Referee have been deleted', 'success');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_categories`
--

DROP TABLE IF EXISTS `tbl_categories`;
CREATE TABLE IF NOT EXISTS `tbl_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_categories`
--

INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(1, 'Agricultura y Agronegocios\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(2, 'Asistencia sanitaria y farmaceutica\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(3, 'CEO y Gerencia General\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(4, 'Comercios y servicios\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(5, 'Comunidad y Social\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(6, 'Contabilidad\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(7, 'Creativo y Dise&#241;o');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(8, 'Educacion y entrenamiento');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(9, 'Estrategia y Consultoria');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(10, 'Fabricacion');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(11, 'Informatica y Telecomunicaciones');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(12, 'Ingenieria y construccion');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(13, 'Investigacion, Ciencia y Biotecnologia');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(14, 'Legal\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(15, 'Marketing, Medios y Marca\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(16, 'Mineria y Recursos Naturales');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(17, 'Proyectos y Administracion');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(18, 'Recursos humanos y administracion');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(19, 'Revision de cuentas');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(20, 'Seguridad\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(21, 'Servicios bancarios y financieros\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(22, 'Transporte y Logistica');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(23, 'Turismo y viajes\n');
INSERT INTO `tbl_categories` (`id`, `category`) VALUES
(24, 'Otros\n');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_countries`
--

DROP TABLE IF EXISTS `tbl_countries`;
CREATE TABLE IF NOT EXISTS `tbl_countries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `country_code` varchar(2) NOT NULL DEFAULT '',
  `country_name` varchar(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=246 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_countries`
--

INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(1, 'AF', 'Afghanistan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(2, 'AL', 'Albania');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(3, 'DZ', 'Algeria');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(4, 'DS', 'American Samoa');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(5, 'AD', 'Andorra');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(6, 'AO', 'Angola');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(7, 'AI', 'Anguilla');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(8, 'AQ', 'Antarctica');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(9, 'AG', 'Antigua and Barbuda');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(10, 'AR', 'Argentina');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(11, 'AM', 'Armenia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(12, 'AW', 'Aruba');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(13, 'AU', 'Australia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(14, 'AT', 'Austria');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(15, 'AZ', 'Azerbaijan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(16, 'BS', 'Bahamas');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(17, 'BH', 'Bahrain');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(18, 'BD', 'Bangladesh');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(19, 'BB', 'Barbados');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(20, 'BY', 'Belarus');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(21, 'BE', 'Belgium');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(22, 'BZ', 'Belize');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(23, 'BJ', 'Benin');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(24, 'BM', 'Bermuda');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(25, 'BT', 'Bhutan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(26, 'BO', 'Bolivia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(27, 'BA', 'Bosnia and Herzegovina');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(28, 'BW', 'Botswana');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(29, 'BV', 'Bouvet Island');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(30, 'BR', 'Brazil');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(31, 'IO', 'British Indian Ocean Territory');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(32, 'BN', 'Brunei Darussalam');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(33, 'BG', 'Bulgaria');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(34, 'BF', 'Burkina Faso');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(35, 'BI', 'Burundi');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(36, 'KH', 'Cambodia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(37, 'CM', 'Cameroon');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(38, 'CA', 'Canada');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(39, 'CV', 'Cape Verde');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(40, 'KY', 'Cayman Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(41, 'CF', 'Central African Republic');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(42, 'TD', 'Chad');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(43, 'CL', 'Chile');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(44, 'CN', 'China');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(45, 'CX', 'Christmas Island');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(46, 'CC', 'Cocos (Keeling) Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(47, 'CO', 'Colombia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(48, 'KM', 'Comoros');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(49, 'CG', 'Congo');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(50, 'CK', 'Cook Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(51, 'CR', 'Costa Rica');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(52, 'HR', 'Croatia (Hrvatska)');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(53, 'CU', 'Cuba');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(54, 'CY', 'Cyprus');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(55, 'CZ', 'Czech Republic');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(56, 'DK', 'Denmark');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(57, 'DJ', 'Djibouti');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(58, 'DM', 'Dominica');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(59, 'DO', 'Dominican Republic');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(60, 'TP', 'East Timor');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(61, 'EC', 'Ecuador');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(62, 'EG', 'Egypt');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(63, 'SV', 'El Salvador');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(64, 'GQ', 'Equatorial Guinea');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(65, 'ER', 'Eritrea');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(66, 'EE', 'Estonia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(67, 'ET', 'Ethiopia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(68, 'FK', 'Falkland Islands (Malvinas)');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(69, 'FO', 'Faroe Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(70, 'FJ', 'Fiji');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(71, 'FI', 'Finland');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(72, 'FR', 'France');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(73, 'FX', 'France, Metropolitan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(74, 'GF', 'French Guiana');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(75, 'PF', 'French Polynesia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(76, 'TF', 'French Southern Territories');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(77, 'GA', 'Gabon');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(78, 'GM', 'Gambia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(79, 'GE', 'Georgia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(80, 'DE', 'Germany');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(81, 'GH', 'Ghana');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(82, 'GI', 'Gibraltar');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(83, 'GK', 'Guernsey');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(84, 'GR', 'Greece');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(85, 'GL', 'Greenland');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(86, 'GD', 'Grenada');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(87, 'GP', 'Guadeloupe');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(88, 'GU', 'Guam');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(89, 'GT', 'Guatemala');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(90, 'GN', 'Guinea');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(91, 'GW', 'Guinea-Bissau');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(92, 'GY', 'Guyana');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(93, 'HT', 'Haiti');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(94, 'HM', 'Heard and Mc Donald Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(95, 'HN', 'Honduras');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(96, 'HK', 'Hong Kong');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(97, 'HU', 'Hungary');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(98, 'IS', 'Iceland');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(99, 'IN', 'India');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(100, 'IM', 'Isle of Man');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(101, 'ID', 'Indonesia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(102, 'IR', 'Iran (Islamic Republic of)');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(103, 'IQ', 'Iraq');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(104, 'IE', 'Ireland');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(105, 'IL', 'Israel');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(106, 'IT', 'Italy');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(107, 'CI', 'Ivory Coast');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(108, 'JE', 'Jersey');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(109, 'JM', 'Jamaica');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(110, 'JP', 'Japan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(111, 'JO', 'Jordan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(112, 'KZ', 'Kazakhstan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(113, 'KE', 'Kenya');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(114, 'KI', 'Kiribati');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(115, 'KP', 'Korea, Democratic People\'s Republic of');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(116, 'KR', 'Korea, Republic of');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(117, 'XK', 'Kosovo');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(118, 'KW', 'Kuwait');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(119, 'KG', 'Kyrgyzstan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(120, 'LA', 'Lao People\'s Democratic Republic');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(121, 'LV', 'Latvia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(122, 'LB', 'Lebanon');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(123, 'LS', 'Lesotho');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(124, 'LR', 'Liberia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(125, 'LY', 'Libyan Arab Jamahiriya');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(126, 'LI', 'Liechtenstein');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(127, 'LT', 'Lithuania');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(128, 'LU', 'Luxembourg');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(129, 'MO', 'Macau');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(130, 'MK', 'Macedonia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(131, 'MG', 'Madagascar');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(132, 'MW', 'Malawi');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(133, 'MY', 'Malaysia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(134, 'MV', 'Maldives');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(135, 'ML', 'Mali');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(136, 'MT', 'Malta');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(137, 'MH', 'Marshall Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(138, 'MQ', 'Martinique');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(139, 'MR', 'Mauritania');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(140, 'MU', 'Mauritius');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(141, 'TY', 'Mayotte');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(142, 'MX', 'Mexico');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(143, 'FM', 'Micronesia, Federated States of');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(144, 'MD', 'Moldova, Republic of');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(145, 'MC', 'Monaco');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(146, 'MN', 'Mongolia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(147, 'ME', 'Montenegro');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(148, 'MS', 'Montserrat');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(149, 'MA', 'Morocco');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(150, 'MZ', 'Mozambique');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(151, 'MM', 'Myanmar');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(152, 'NA', 'Namibia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(153, 'NR', 'Nauru');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(154, 'NP', 'Nepal');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(155, 'NL', 'Netherlands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(156, 'AN', 'Netherlands Antilles');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(157, 'NC', 'New Caledonia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(158, 'NZ', 'New Zealand');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(159, 'NI', 'Nicaragua');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(160, 'NE', 'Niger');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(161, 'NG', 'Nigeria');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(162, 'NU', 'Niue');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(163, 'NF', 'Norfolk Island');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(164, 'MP', 'Northern Mariana Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(165, 'NO', 'Norway');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(166, 'OM', 'Oman');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(167, 'PK', 'Pakistan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(168, 'PW', 'Palau');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(169, 'PS', 'Palestine');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(170, 'PA', 'Panama');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(171, 'PG', 'Papua New Guinea');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(172, 'PY', 'Paraguay');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(173, 'PE', 'Peru');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(174, 'PH', 'Philippines');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(175, 'PN', 'Pitcairn');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(176, 'PL', 'Poland');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(177, 'PT', 'Portugal');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(178, 'PR', 'Puerto Rico');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(179, 'QA', 'Qatar');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(180, 'RE', 'Reunion');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(181, 'RO', 'Romania');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(182, 'RU', 'Russian Federation');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(183, 'RW', 'Rwanda');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(184, 'KN', 'Saint Kitts and Nevis');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(185, 'LC', 'Saint Lucia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(186, 'VC', 'Saint Vincent and the Grenadines');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(187, 'WS', 'Samoa');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(188, 'SM', 'San Marino');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(189, 'ST', 'Sao Tome and Principe');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(190, 'SA', 'Saudi Arabia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(191, 'SN', 'Senegal');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(192, 'RS', 'Serbia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(193, 'SC', 'Seychelles');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(194, 'SL', 'Sierra Leone');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(195, 'SG', 'Singapore');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(196, 'SK', 'Slovakia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(197, 'SI', 'Slovenia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(198, 'SB', 'Solomon Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(199, 'SO', 'Somalia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(200, 'ZA', 'South Africa');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(201, 'GS', 'South Georgia South Sandwich Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(202, 'ES', 'Spain');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(203, 'LK', 'Sri Lanka');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(204, 'SH', 'St. Helena');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(205, 'PM', 'St. Pierre and Miquelon');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(206, 'SD', 'Sudan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(207, 'SR', 'Suriname');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(208, 'SJ', 'Svalbard and Jan Mayen Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(209, 'SZ', 'Swaziland');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(210, 'SE', 'Sweden');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(211, 'CH', 'Switzerland');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(212, 'SY', 'Syrian Arab Republic');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(213, 'TW', 'Taiwan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(214, 'TJ', 'Tajikistan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(215, 'TZ', 'Tanzania, United Republic of');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(216, 'TH', 'Thailand');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(217, 'TG', 'Togo');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(218, 'TK', 'Tokelau');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(219, 'TO', 'Tonga');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(220, 'TT', 'Trinidad and Tobago');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(221, 'TN', 'Tunisia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(222, 'TR', 'Turkey');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(223, 'TM', 'Turkmenistan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(224, 'TC', 'Turks and Caicos Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(225, 'TV', 'Tuvalu');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(226, 'UG', 'Uganda');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(227, 'UA', 'Ukraine');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(228, 'AE', 'United Arab Emirates');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(229, 'GB', 'United Kingdom');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(230, 'US', 'United States');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(231, 'UM', 'United States minor outlying islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(232, 'UY', 'Uruguay');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(233, 'UZ', 'Uzbekistan');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(234, 'VU', 'Vanuatu');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(235, 'VA', 'Vatican City State');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(236, 'VE', 'Venezuela');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(237, 'VN', 'Vietnam');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(238, 'VG', 'Virgin Islands (British)');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(239, 'VI', 'Virgin Islands (U.S.)');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(240, 'WF', 'Wallis and Futuna Islands');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(241, 'EH', 'Western Sahara');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(242, 'YE', 'Yemen');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(243, 'ZR', 'Zaire');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(244, 'ZM', 'Zambia');
INSERT INTO `tbl_countries` (`id`, `country_code`, `country_name`) VALUES
(245, 'ZW', 'Zimbabwe');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_experience`
--

DROP TABLE IF EXISTS `tbl_experience`;
CREATE TABLE IF NOT EXISTS `tbl_experience` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_no` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `supervisor` varchar(255) NOT NULL,
  `supervisor_phone` varchar(255) NOT NULL,
  `start_date` varchar(255) NOT NULL,
  `end_date` varchar(255) NOT NULL,
  `duties` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_experience`
--

INSERT INTO `tbl_experience` (`id`, `member_no`, `title`, `institution`, `supervisor`, `supervisor_phone`, `start_date`, `end_date`, `duties`) VALUES
(4, 'EM073265743', 'Tech Lid Ing Software', 'Municipio De Cayambe', 'ING Oscar Parraga', '0999878412', 'Marzo 2024', ' Enero 2025', 'Desarrollo , Control, Depuración y DESPLIEGUE de la aplicación SPGCT bajo una infraestructura de microservicios, liderando el equipo de desarrollo Backend y Frontend.');
INSERT INTO `tbl_experience` (`id`, `member_no`, `title`, `institution`, `supervisor`, `supervisor_phone`, `start_date`, `end_date`, `duties`) VALUES
(5, 'EM073265743', 'Director', 'Comando Conjunto De Las Fuerzas Armadas Del Ecuador', 'Santiago Solis', '09954655404', 'Abril 2023 ', 'Disiembre 2023', 'Gestor del Equipo de Dominio y Lider Tecnico en su fase de Migracion a la nueva infraestructura del parque informático del comando conjunto de las fuerzas Armadas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_jobs`
--

DROP TABLE IF EXISTS `tbl_jobs`;
CREATE TABLE IF NOT EXISTS `tbl_jobs` (
  `job_id` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `experience` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `responsibility` longtext NOT NULL,
  `requirements` longtext NOT NULL,
  `company` varchar(255) NOT NULL,
  `date_posted` varchar(255) NOT NULL,
  `closing_date` varchar(255) NOT NULL,
  `enc_id` int  NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`enc_id`),
  UNIQUE KEY `job_id` (`job_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_jobs`
--

INSERT INTO `tbl_jobs` (`job_id`, `title`, `city`, `country`, `category`, `type`, `experience`, `description`, `responsibility`, `requirements`, `company`, `date_posted`, `closing_date`, `enc_id`) VALUES
('9580545210', 'Desarrollador Full Stack', 'Quito', 'Ecuador', 'Investigacion, Ciencia y Biotecnologia', 'Full-time', '1 Year', '<p>Somos una empresa global con presencia en más de 55 países y 600.000+ asociados a nivel global. En Latinoamérica estamos en 9 países (Chile, Argentina, México, Uruguay, Colombia, Guatemala, Perú, Ecuador, Brasil) y ya somos más de 26.000 asociados que hacen parte de esta gran familia latinoamericana.<br></p><p>Hoy en TCS Ecuador queremos invitarte a que te unas a nosotros y transformemos el mundo a través de la tecnología, siendo parte de nuestro equipo como DESARROLLADOR EN BIZAGI. A continuación vas a ver los requerimientos:</p>', '<p>Utilizar las herramientas y capacidades de la plataforma para transformar los procesos de negocio, haciéndolos más eficientes, automatizados y alineador con las necesidades estratégicas de la organización. <br></p>', '<p>Conocimientos:</p><ul><li>Consultoria de Automatización Bizagi, ingeniería de procesos BMP y analista BPM, BPMS, BPMN, además de especialista en BPM.</li><li>Analista de sistemas Bizagi, Bizagi developer, automatización de procesos.</li><li>Adecuado manejo del ciclo de desarrollo del Software y sus fases (ALM) desde el levantamiento hasta su implementación y soporte.</li><li>Conocimientos técnicos en Modelamiento de proceso con notación BPMN, Análisis de negocio y procesos. Metodología BPM RAD.</li><li>Análisis, Diseño y Programación Orientada a Objetos POO, SOLID o MVC.</li><li>Experiencia automatizando procesos con el BPM Bizagi Modeler (BPM Bizagi Studio), automatización de procesos de negocio, versión 10 en adelante.</li><li>Experiencia con lenguajes de programación como .NET, C# y/ Javascript o Node.Js.</li></ul>', 'CM835956647', 'September 13, 2024', '30/12/2024', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_job_applications`
--

DROP TABLE IF EXISTS `tbl_job_applications`;
CREATE TABLE IF NOT EXISTS `tbl_job_applications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_no` varchar(255) NOT NULL,
  `job_id` varchar(255) NOT NULL,
  `application_date` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_job_applications`
--

INSERT INTO `tbl_job_applications` (`id`, `member_no`, `job_id`, `application_date`) VALUES
(5, 'EM073265743', '9580545210', '09/13/2024');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_language`
--

DROP TABLE IF EXISTS `tbl_language`;
CREATE TABLE IF NOT EXISTS `tbl_language` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_no` varchar(255) NOT NULL,
  `language` varchar(255) NOT NULL,
  `speak` varchar(255) NOT NULL,
  `reading` varchar(255) NOT NULL,
  `writing` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_language`
--

INSERT INTO `tbl_language` (`id`, `member_no`, `language`, `speak`, `reading`, `writing`) VALUES
(2, 'EM073265743', 'Ingles', 'Good', 'Good', 'Fair');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_other_attachments`
--

DROP TABLE IF EXISTS `tbl_other_attachments`;
CREATE TABLE IF NOT EXISTS `tbl_other_attachments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_no` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `issuer` varchar(255) NOT NULL,
  `attachment` longblob NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_other_attachments`
--

INSERT INTO `tbl_other_attachments` (`id`, `member_no`, `title`, `issuer`, `attachment`) VALUES
(2, 'EM073265743', 'Licenvia De Conducir Tipo B', 'AMT', X'');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_professional_qualification`
--

DROP TABLE IF EXISTS `tbl_professional_qualification`;
CREATE TABLE IF NOT EXISTS `tbl_professional_qualification` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_no` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `timeframe` varchar(255) NOT NULL,
  `certificate` longblob NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_professional_qualification`
--

INSERT INTO `tbl_professional_qualification` (`id`, `member_no`, `country`, `institution`, `title`, `timeframe`, `certificate`) VALUES
(4, 'EM073265743', 'Ecuador', 'Ministerio Del Trabajo', 'Ofimatica', '2023', X'');
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
INSERT INTO `tbl_professional_qualification` (`id`, `member_no`, `country`, `institution`, `title`, `timeframe`, `certificate`) VALUES
(5, 'EM073265743', 'Ecuador', 'Instituto Tecnológico Ecuatoriano De Productividad', 'Big Data', '2024', X'');
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
INSERT INTO `tbl_professional_qualification` (`id`, `member_no`, `country`, `institution`, `title`, `timeframe`, `certificate`) VALUES
(6, 'EM073265743', 'Ecuador', 'Municipio De Cayambe', 'Sistema De Participación De Garantías Comunitarias Y Territorial', 'Marzo 2024', X'');
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_referees`
--

DROP TABLE IF EXISTS `tbl_referees`;
CREATE TABLE IF NOT EXISTS `tbl_referees` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_no` varchar(255) NOT NULL,
  `ref_name` varchar(255) NOT NULL,
  `ref_mail` varchar(255) NOT NULL,
  `ref_title` varchar(255) NOT NULL,
  `ref_phone` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_referees`
--

INSERT INTO `tbl_referees` (`id`, `member_no`, `ref_name`, `ref_mail`, `ref_title`, `ref_phone`, `institution`) VALUES
(2, 'EM073265743', 'Santiago Solis', 'siatiago.solis@intsuperior.edu.ec', 'Ingeniero En Mecatronica', '0959486751', 'INSTITUTO NELSON TORRES');
INSERT INTO `tbl_referees` (`id`, `member_no`, `ref_name`, `ref_mail`, `ref_title`, `ref_phone`, `institution`) VALUES
(3, 'EM073265743', 'Ing Juan David Chimarro', 'Juan.David@intsuperior.edu.ec', 'Ingeniero', '0995597863', 'ITS NELSON TORRES');
INSERT INTO `tbl_referees` (`id`, `member_no`, `ref_name`, `ref_mail`, `ref_title`, `ref_phone`, `institution`) VALUES
(4, 'EM073265743', 'Ing Martin Luzon', 'Martin.Luzon@gmail.com', 'Ingeniero', '0999145223', 'ITS NELSON TORRES');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_tokens`
--

DROP TABLE IF EXISTS `tbl_tokens`;
CREATE TABLE IF NOT EXISTS `tbl_tokens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_training`
--

DROP TABLE IF EXISTS `tbl_training`;
CREATE TABLE IF NOT EXISTS `tbl_training` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_no` varchar(255) NOT NULL,
  `training` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `timeframe` varchar(255) NOT NULL,
  `certificate` longblob,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_training`
--

INSERT INTO `tbl_training` (`id`, `member_no`, `training`, `institution`, `timeframe`, `certificate`) VALUES
(4, 'EM073265743', 'Inteligencia Artificial', 'Instituto Nelson Torres', '2023', X'');
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_users`
--

DROP TABLE IF EXISTS `tbl_users`;
CREATE TABLE IF NOT EXISTS `tbl_users` (
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL DEFAULT '-',
  `bdate` varchar(255) NOT NULL DEFAULT '-',
  `bmonth` varchar(255) NOT NULL DEFAULT '-',
  `byear` varchar(255) NOT NULL DEFAULT '-',
  `email` varchar(255) NOT NULL,
  `education` varchar(255) NOT NULL DEFAULT '-',
  `title` varchar(255) NOT NULL DEFAULT 'Your professional',
  `city` varchar(255) NOT NULL DEFAULT '-',
  `street` varchar(255) NOT NULL DEFAULT '-',
  `zip` varchar(255) NOT NULL DEFAULT '-',
  `country` varchar(255) NOT NULL DEFAULT '-',
  `phone` varchar(255) NOT NULL DEFAULT '-',
  `about` longtext,
  `avatar` longblob,
  `services` longtext,
  `expertise` longtext,
  `people` varchar(255) NOT NULL DEFAULT '-',
  `last_login` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `website` varchar(255) NOT NULL DEFAULT '-',
  `login` varchar(255) NOT NULL,
  `member_no` varchar(255) NOT NULL,
  PRIMARY KEY (`member_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `tbl_users`
--

INSERT INTO `tbl_users` (`first_name`, `last_name`, `gender`, `bdate`, `bmonth`, `byear`, `email`, `education`, `title`, `city`, `street`, `zip`, `country`, `phone`, `about`, `avatar`, `services`, `expertise`, `people`, `last_login`, `role`, `website`, `login`, `member_no`) VALUES
('Nexo Byte', '', '-', '-', '-', 'Quito', 'admin@int', '-', 'Corp.', 'Condado', 'N76', '2024', 'Ecuador', '0959491061', 'Nexo Byte fue fundada en 2024 con el objetivo de ayudar a las empresas a resolver sus problemas y optimizar sus procesos tecnológicos mediante el uso de software de alta calidad. Desde el principio, nuestro enfoque ha sido mejorar el rendimiento empresarial a través de la aplicación eficiente de soluciones tecnológicas, adaptadas a las necesidades específicas de cada cliente. Con el compromiso de brindar un servicio óptimo, nuestra empresa se ha posicionado como un aliado estratégico para empresas que buscan optimizar sus operaciones mediante la tecnología.<br>', X'', '<p>En Nexo Byte, ofrecemos una amplia gama de servicios tecnológicos diseñados para satisfacer las necesidades únicas de cada cliente:</p><ul><li><strong>Desarrollo de Software personalizado:</strong> Creamos soluciones de software a medida para escritorio, web y móvil, adaptadas a las necesidades específicas de cada empresa.</li><li><strong>Cableado estructurado y servicios de redes LAN:</strong> Implementamos infraestructuras de red seguras y eficientes para mejorar la conectividad empresarial.</li><li><strong>Mantenimiento de equipos tecnológicos:</strong> Ofrecemos servicios completos de mantenimiento preventivo y correctivo para equipos tecnológicos.</li><li><strong>Consultoría en tecnología empresarial:</strong> Ayudamos a las empresas a definir e implementar estrategias tecnológicas que mejoren su rendimiento.</li></ul><p>Nuestro servicio principal se destaca en la <strong>creación de páginas web</strong> y la <strong>automatización de procesos manuales</strong>, brindando soluciones personalizadas que mejoran la eficiencia y productividad de nuestros clientes.</p>', '<p>Con <strong>2 años de experiencia</strong> en el desarrollo de software, hemos trabajado con clientes del sector gubernamental, como el <strong>Comando Conjunto de las Fuerzas Armadas</strong> y el <strong>Municipio de Cayambe</strong> en Ecuador, ayudándolos a implementar soluciones tecnológicas que mejoran su gestión y rendimiento. Aunque atendemos a empresas de diversos sectores, nos especializamos en el trabajo con entidades gubernamentales, ofreciendo soluciones tecnológicas que optimizan procesos críticos.</p><p>Nos mantenemos a la vanguardia de la industria a través de <strong>proyectos de investigación continua</strong>, lo que nos permite ofrecer a nuestros clientes las últimas innovaciones y tendencias en el ámbito tecnológico.</p>', '1-10', '10-11-2024 10:11 PM [EAT +03:00]', 'employer', 'www.NexoByte', '2f736f83b3abbe013fef14e8029f2788', 'CM835956647');
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
-- Archivo binario omitido para evitar max_allowed_packet / MySQL server has gone away.
INSERT INTO `tbl_users` (`first_name`, `last_name`, `gender`, `bdate`, `bmonth`, `byear`, `email`, `education`, `title`, `city`, `street`, `zip`, `country`, `phone`, `about`, `avatar`, `services`, `expertise`, `people`, `last_login`, `role`, `website`, `login`, `member_no`) VALUES
('Omar Alexander', 'Sani', 'Male', '01', '01', '2024', 'omarxdj4@gmail.com', 'Tercer Nivel', 'Desarrollador De Software', 'Quito', 'Condado', '2024', 'Ecuador', '0963285407', '<i></i><b></b><b><br><br>Ingeniero en Tecnologías Informáticas | Ingeniero en Desarrollo de Software | </b><small></small><b> Seguridad Informática<br></b><br>Soy Profesional en <b></b>Desarrollo de Software orientado a Seguridad Informática y experiencia en gestión de proyectos tecnológicos.<br><br>He liderado proyectos innovadores como <b>SPG-CT Cayambe y EmpleaTec</b>, una plataforma de empleo para el Instituto Nelson Torres, que conecta talento con oportunidades a través de tecnología accesible. Mi capacidad para liderar equipos multidisciplinarios y ejecutar estrategias tecnológicas ha sido clave para el éxito de estos proyectos.<br><b><br>Habilidades clave:</b><ul><li>-Conocimineto en Tecnologias como Java, Vue, Angular, Typscript, Web, Docker, C#, .Net ,Mysql MongoDb</li><li>- Diseño e implementación de arquitecturas de microservicios y aplicaciones escalables.</li><li>- Gestión de proyectos tecnológicos y liderazgo de equipos.</li><li>- Comunicación efectiva y habilidades de liderazgo.</li><li>- Conocimientos avanzados en redes y cableado estructurado.</li><li>- Administración de infraestructuras tecnológicas para el Comando Conjunto de las Fuerzas Armadas del Ecuador.</li></ul><p><b></b></p>', X'', NULL, NULL, '-', '11-11-2024 05:11 AM [EAT +03:00]', 'employee', '-', 'dee7ffed5dc99035bb13968778cbc825', 'EM073265743');

-- Cuenta administradora inicial para EmpleaTec 2.0
SET @admin_email = 'admin@empleatec.local';
SET @admin_password = 'EmpleaTec2026!';
SET @admin_member_no = 'AD000000001';

UPDATE `tbl_users`
SET `role` = 'admin'
WHERE `email` = @admin_email;

INSERT INTO `tbl_users` (
  `first_name`, `last_name`, `gender`, `bdate`, `bmonth`, `byear`,
  `email`, `education`, `title`, `city`, `street`, `zip`, `country`,
  `phone`, `about`, `avatar`, `services`, `expertise`, `people`,
  `last_login`, `role`, `website`, `login`, `member_no`
)
SELECT
  'Administrador', 'EmpleaTec', '-', '-', '-', '-',
  @admin_email, '-', 'Administración del sistema', 'Cayambe', '-', '-', 'Ecuador',
  '-', 'Cuenta administradora inicial.', NULL, NULL, NULL, '-',
  'Cuenta creada durante la instalación', 'admin', '-', MD5(@admin_password), @admin_member_no
WHERE NOT EXISTS (SELECT 1 FROM `tbl_users` WHERE `email` = @admin_email)
  AND NOT EXISTS (SELECT 1 FROM `tbl_users` WHERE `member_no` = @admin_member_no);

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
