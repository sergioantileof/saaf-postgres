
DROP TABLE IF EXISTS `suscripciones_medios_pagos`;

CREATE TABLE `suscripciones_medios_pagos` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `periodicidad` INT(3) UNSIGNED NOT NULL COMMENT '1 = mensual ; 3 = trimestral; 6 = semestral ; 12 = anual',
	`moneda` ENUM('uf', 'clp', 'usd') NULL DEFAULT 'clp',
	`monto` DOUBLE(20,2) NOT NULL,
	`dia_cobro` INT(5) NULL DEFAULT '1',
	`fecha_inicio` DATE NULL DEFAULT NULL,
	`producto_plan_id` BIGINT(20) UNSIGNED NOT NULL,
	`medio_pago_id` BIGINT(20) UNSIGNED NOT NULL,
	`user_id` BIGINT(20) UNSIGNED NOT NULL,
	`empresa_id` BIGINT(20) UNSIGNED NOT NULL,
	`estado_id` BIGINT(20) UNSIGNED NOT NULL DEFAULT '1',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
    INDEX `suscripciones_medios_pagos_producto_plan_id_foreign` (`producto_plan_id`) USING BTREE,
    INDEX `suscripciones_medios_pagos_medio_pago_id_foreign` (`medio_pago_id`) USING BTREE,
	INDEX `suscripciones_medios_pagos_user_id_foreign` (`user_id`) USING BTREE,
	INDEX `suscripciones_medios_pagos_empresa_id_foreign` (`empresa_id`) USING BTREE,
	INDEX `suscripciones_medios_pagos_estado_id_foreign` (`estado_id`) USING BTREE,
    CONSTRAINT `suscripciones_medios_pagos_producto_plan_id_foreign` FOREIGN KEY (`producto_plan_id`) REFERENCES `productos_planes` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `suscripciones_medios_pagos_medio_pago_id_foreign` FOREIGN KEY (`medio_pago_id`) REFERENCES `medio_pagos` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `suscripciones_medios_pagos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `suscripciones_medios_pagos_empresa_id_foreign` FOREIGN KEY (`empresa_id`) REFERENCES `empresas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `suscripciones_medios_pagos_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB;


DROP TABLE IF EXISTS `suscripciones_tokens`;

CREATE TABLE `suscripciones_tokens` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`codigo_respuesta` INT(5) NOT NULL,
	`user_tbk` VARCHAR(100) NOT NULL,
	`codigo_autorizacion` INT(10) NOT NULL,
	`tarjeta_numero` VARCHAR(20) NULL DEFAULT NULL COMMENT 'últimos 4 dígitos' COLLATE 'utf8mb4_unicode_ci',
	`tarjeta_tipo` VARCHAR(20) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`token` VARCHAR(255) NULL DEFAULT NULL COMMENT 'token de algún medio de pago' COLLATE 'utf8mb4_unicode_ci',
	`suscripcion_medio_pago_id` BIGINT(20) UNSIGNED NOT NULL,
	`empresa_id` BIGINT(20) UNSIGNED NOT NULL,
	`user_id` BIGINT(20) UNSIGNED NOT NULL,
	`estado_id` BIGINT(20) UNSIGNED NOT NULL DEFAULT '1',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `suscripciones_tokens_suscripcion_medio_pago_id_foreign` (`suscripcion_medio_pago_id`) USING BTREE,    
	INDEX `suscripciones_tokens_empresa_id_foreign` (`empresa_id`) USING BTREE,
	INDEX `suscripciones_tokens_user_id_foreign` (`user_id`) USING BTREE,
	INDEX `suscripciones_tokens_estado_id_foreign` (`estado_id`) USING BTREE,
  	CONSTRAINT `suscripciones_tokens_suscripcion_medio_pago_id_foreign` FOREIGN KEY (`suscripcion_medio_pago_id`) REFERENCES `suscripciones_medios_pagos` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `suscripciones_tokens_empresa_id_foreign` FOREIGN KEY (`empresa_id`) REFERENCES `empresas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `suscripciones_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `suscripciones_tokens_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB;


