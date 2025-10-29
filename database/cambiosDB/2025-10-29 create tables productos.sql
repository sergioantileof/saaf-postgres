

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `productos`;

CREATE TABLE `productos` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`titulo` VARCHAR(50) NOT NULL COLLATE 'utf8mb4_unicode_ci',
    `slug` VARCHAR(60) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`descripcion` TEXT NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB AUTO_INCREMENT=1;


DROP TABLE IF EXISTS `productos_detalles`;

CREATE TABLE `productos_detalles` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `producto_id` BIGINT(20) UNSIGNED NOT NULL,
	`titulo` VARCHAR(50) NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`descripcion` TEXT NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
    INDEX `productos_detalles_producto_id_foreign` (`producto_id`) USING BTREE,
    CONSTRAINT `productos_detalles_producto_id_foreign` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB AUTO_INCREMENT=1;


DROP TABLE IF EXISTS `productos_planes`;

CREATE TABLE `productos_planes` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`titulo` VARCHAR(50) NOT NULL COLLATE 'utf8mb4_unicode_ci',
    `slug` VARCHAR(60) NOT NULL COLLATE 'utf8mb4_unicode_ci',
    `descripcion` TEXT NOT NULL COLLATE 'utf8mb4_unicode_ci',
    `precio` DOUBLE(8,2) NOT NULL,
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB AUTO_INCREMENT=1;


DROP TABLE IF EXISTS `productos_planes_detalles`;

CREATE TABLE `productos_planes_detalles` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `producto_plan_id` BIGINT(20) UNSIGNED NOT NULL,
    `producto_detalle_id` BIGINT(20) UNSIGNED NOT NULL,
	`valor` VARCHAR(25) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
    `mostrar` ENUM('0','1') NULL DEFAULT '0',
    `configurable` ENUM('0','1') NULL DEFAULT '0',
    `descripcion` TEXT NOT NULL COLLATE 'utf8mb4_unicode_ci',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
    INDEX `productos_planes_detalles_producto_plan_id_foreign` (`producto_plan_id`) USING BTREE,
    INDEX `productos_planes_detalles_producto_detalle_id_foreign` (`producto_detalle_id`) USING BTREE,    
    CONSTRAINT `productos_planes_detalles_producto_plan_id_foreign` FOREIGN KEY (`producto_plan_id`) REFERENCES `productos_planes` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `productos_planes_detalles_producto_detalle_id_foreign` FOREIGN KEY (`producto_detalle_id`) REFERENCES `productos_detalles` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB AUTO_INCREMENT=1;


SET FOREIGN_KEY_CHECKS = 1;
