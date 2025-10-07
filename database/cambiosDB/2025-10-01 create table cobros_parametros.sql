
SELECT * FROM `cobros`;

SELECT * FROM `cobros_parametros`;


DROP TABLE IF EXISTS `cobros_parametros`;

CREATE TABLE `cobros_parametros` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`cobro_id` BIGINT(20) UNSIGNED NOT NULL UNIQUE,
	`aprobacion_importacion` ENUM('0','1') NOT NULL DEFAULT '0',
	`observacion_importacion` TEXT NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `cobros_parametros_cobro_id_foreign` (`cobro_id`) USING BTREE,
	CONSTRAINT `cobros_parametros_cobro_id_foreign` FOREIGN KEY (`cobro_id`) REFERENCES `cobros` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB;


INSERT INTO `cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (1, 1, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (2, 2, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (3, 3, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (4, 4, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (5, 5, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (6, 6, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (7, 7, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (8, 8, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (9, 9, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (10, 10, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (11, 11, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (12, 12, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (13, 13, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (14, 14, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (15, 15, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (16, 16, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (17, 17, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (18, 18, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (19, 19, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (20, 20, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (21, 21, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (22, 22, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (23, 23, NOW(), NOW());
INSERT INTO `dbsura01`.`cobros_parametros` (`id`, `cobro_id`, `created_at`, `updated_at`) VALUES (24, 24, NOW(), NOW());

