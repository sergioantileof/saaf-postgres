


ALTER TABLE `clientes`
	CHANGE COLUMN `nombres` `nombres` VARCHAR(120) NOT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `id`,
	CHANGE COLUMN `apellidos` `apellidos` VARCHAR(120) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `nombres`,
	ADD COLUMN `apellido_materno` VARCHAR(60) NULL DEFAULT NULL AFTER `apellidos`,
	ADD COLUMN `sexo_codigo` VARCHAR(5) NULL DEFAULT NULL AFTER `contacto_email`,
	ADD COLUMN `sexo` VARCHAR(5) NULL DEFAULT NULL AFTER `sexo_codigo`,
	ADD COLUMN `fecha_nacimiento` DATE NULL DEFAULT NULL AFTER `sexo`,
	ADD COLUMN `codigo_pais` VARCHAR(10) NULL DEFAULT NULL AFTER `fecha_nacimiento`;



