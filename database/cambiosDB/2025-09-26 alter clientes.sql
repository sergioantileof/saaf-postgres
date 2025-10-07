
SELECT * FROM `clientes`;


ALTER TABLE `clientes`
	CHANGE COLUMN `nombres` `nombres` VARCHAR(120) NOT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `id`,
	CHANGE COLUMN `apellidos` `apellidos` VARCHAR(120) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `nombres`,
	ADD COLUMN `apellido_materno` VARCHAR(60) NULL DEFAULT NULL AFTER `apellidos`,
	
	-- ADD COLUMN `contacto_cel` ENUM('0','1') NOT NULL DEFAULT '1' AFTER `nuevos_contactos`,
	-- ADD COLUMN `contacto_sms` ENUM('0','1') NOT NULL DEFAULT '1' AFTER `contacto_cel`,
	-- ADD COLUMN `contacto_wsp` ENUM('0','1') NOT NULL DEFAULT '1' AFTER `contacto_sms`,
	-- ADD COLUMN `contacto_email` ENUM('0','1') NOT NULL DEFAULT '1' AFTER `contacto_wsp`,
			
	ADD COLUMN `sexo_codigo` VARCHAR(5) NULL DEFAULT NULL AFTER `contacto_email`,
	ADD COLUMN `sexo` VARCHAR(5) NULL DEFAULT NULL AFTER `sexo_codigo`,
	ADD COLUMN `fecha_nacimiento` DATE NULL DEFAULT NULL AFTER `sexo`,
	ADD COLUMN `codigo_pais` VARCHAR(10) NULL DEFAULT NULL AFTER `fecha_nacimiento`;



