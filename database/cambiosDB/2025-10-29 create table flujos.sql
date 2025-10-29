
DROP TABLE IF EXISTS `flujos`;

CREATE TABLE `flujos` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  	`titulo` VARCHAR(50) NOT NULL,
	`ciclo` BIGINT(20) UNSIGNED NULL DEFAULT '0',
	`user_id` BIGINT(20) UNSIGNED NOT NULL,
	`estado_id` BIGINT(20) UNSIGNED NOT NULL DEFAULT '1',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `user_flujos_user_id_foreign` (`user_id`) USING BTREE,
	INDEX `user_flujos_estado_id_foreign` (`estado_id`) USING BTREE,
	CONSTRAINT `user_flujos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `user_flujos_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
) COLLATE='utf8mb4_unicode_ci' ENGINE=INNODB AUTO_INCREMENT=1;

INSERT INTO `dbsura01`.`flujos` (`id`, `titulo`, `ciclo`, `user_id`, `created_at`, `updated_at`) 
VALUES (1, 'contratación', 2, 14, NOW(), NOW());


