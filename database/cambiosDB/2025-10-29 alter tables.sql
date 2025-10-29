
ALTER TABLE `empresas`
	CHANGE COLUMN `razon_social` `razon_social` VARCHAR(255) NULL COLLATE 'utf8mb4_unicode_ci' AFTER `id`,
	CHANGE COLUMN `rut` `rut` INT(11) NULL AFTER `razon_social`,
	CHANGE COLUMN `dv` `dv` VARCHAR(255) NULL COLLATE 'utf8mb4_unicode_ci' AFTER `rut`,
	CHANGE COLUMN `persona` `persona` VARCHAR(255) NULL COLLATE 'utf8mb4_unicode_ci' AFTER `dv`,
	CHANGE COLUMN `email` `email` VARCHAR(255) NULL COLLATE 'utf8mb4_unicode_ci' AFTER `persona`,
	CHANGE COLUMN `telefono` `telefono` VARCHAR(255) NULL COLLATE 'utf8mb4_unicode_ci' AFTER `email`;

ALTER TABLE `envio_emails`
	CHANGE COLUMN `cobro_id` `cobro_id` BIGINT(20) UNSIGNED NULL AFTER `user_id`;

ALTER TABLE `empresas`
	ADD COLUMN `giro` VARCHAR(255) NULL DEFAULT NULL AFTER `telefono`,
	ADD COLUMN `direccion` VARCHAR(255) NULL DEFAULT NULL AFTER `giro`,
	ADD COLUMN `ciudad` VARCHAR(100) NULL DEFAULT NULL AFTER `direccion`,
	ADD COLUMN `comuna` VARCHAR(100) NULL DEFAULT NULL AFTER `ciudad`;

ALTER TABLE `medio_pagos`
	ADD COLUMN `imagen` VARCHAR(50) NULL DEFAULT NULL AFTER `tipo_proceso`;

INSERT INTO `medio_pagos` (`id`, `titulo`, `tipo_proceso`, `imagen`, `cobros`, `estado_id`) 
VALUES (1, 'oneclick transbank', 'a', 'tarjetas.png', 1, 1);
INSERT INTO `medio_pagos` (`id`, `titulo`, `tipo_proceso`, `imagen`, `cobros`, `estado_id`) 
VALUES (2, 'transferencia bancaria', 'a', 'transferencia-bancaria.png', 1, 1);

ALTER TABLE `users`
	ADD COLUMN `codigo_acceso` VARCHAR(100) NULL DEFAULT NULL AFTER `google2fa_secret`;
