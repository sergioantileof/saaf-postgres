
DROP TABLE IF EXISTS `cartolas_sucursales`;

CREATE TABLE `cartolas_sucursales` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`cartola_id` BIGINT(20) UNSIGNED NOT NULL,
    `sucursal_id` BIGINT(20) UNSIGNED NOT NULL,
	`estado_id` BIGINT(20) UNSIGNED NOT NULL,
	`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	`updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `cartolas_sucursales_cartola_id_foreign` (`cartola_id`) USING BTREE,
	INDEX `cartolas_sucursales_sucursal_id_foreign` (`sucursal_id`) USING BTREE,
   INDEX `cartolas_sucursales_estado_id_foreign` (`estado_id`) USING BTREE,
	CONSTRAINT `cartolas_sucursales_cartola_id_foreign` FOREIGN KEY (`cartola_id`) REFERENCES `cartolas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
   CONSTRAINT `cartolas_sucursales_sucursal_id_foreign` FOREIGN KEY (`sucursal_id`) REFERENCES `sucursales` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `cartolas_sucursales_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB AUTO_INCREMENT=1;



