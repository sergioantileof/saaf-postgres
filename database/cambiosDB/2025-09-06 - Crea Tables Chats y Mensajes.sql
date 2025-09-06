
DROP TABLE IF EXISTS `chats`;

CREATE TABLE `chats` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	`origen` VARCHAR(15) NOT NULL DEFAULT 'web' COLLATE 'utf8mb4_unicode_ci' COMMENT 'web, wsp',
	`user_id` BIGINT(20) UNSIGNED NOT NULL,
    `user_asigna_id` BIGINT(20) UNSIGNED NOT NULL,
	`estado_id` BIGINT(20) UNSIGNED NOT NULL DEFAULT '1',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
	INDEX `chats_user_id_foreign` (`user_id`) USING BTREE,
    INDEX `chats_user_asigna_id_foreign` (`user_asigna_id`) USING BTREE,
	INDEX `chats_estado_id_foreign` (`estado_id`) USING BTREE,
	CONSTRAINT `chats_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `chats_user_asigna_id_foreign` FOREIGN KEY (`user_asigna_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `chats_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB;


DROP TABLE IF EXISTS `chats_mensajes`;

CREATE TABLE `chats_mensajes` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,	
    `texto` LONGTEXT NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
    `leido` ENUM('0','1') NOT NULL DEFAULT '0',
    `chat_id` BIGINT(20) UNSIGNED NOT NULL,
	`user_id` BIGINT(20) UNSIGNED NOT NULL,    
    `user_asigna_id` BIGINT(20) UNSIGNED NOT NULL,
	`estado_id` BIGINT(20) UNSIGNED NOT NULL DEFAULT '1',
	`created_at` TIMESTAMP NULL DEFAULT NULL,
	`updated_at` TIMESTAMP NULL DEFAULT NULL,
	PRIMARY KEY (`id`) USING BTREE,
    INDEX `chats_mensajes_chat_id_foreign` (`chat_id`) USING BTREE,
	INDEX `chats_mensajes_user_id_foreign` (`user_id`) USING BTREE,
    INDEX `chats_mensajes_asigna_id_foreign` (`user_asigna_id`) USING BTREE,    
	INDEX `chats_mensajes_estado_id_foreign` (`estado_id`) USING BTREE,
	CONSTRAINT `chats_mensajes_chat_id_foreign` FOREIGN KEY (`chat_id`) REFERENCES `chats` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
	CONSTRAINT `chats_mensajes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `chats_mensajes_asigna_id_foreign` FOREIGN KEY (`user_asigna_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,    
	CONSTRAINT `chats_mensajes_estado_id_foreign` FOREIGN KEY (`estado_id`) REFERENCES `estados` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB;
