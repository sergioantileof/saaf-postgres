


INSERT INTO `discos` (`id`, `proceso_id`, `driver`, `ruta`, `key`, `clave`, `nombre`, `region`, `url`, `puerto`, `tiempo`, `estado_id`, `created_at`, `updated_at`) 
VALUES (2, 35, 's3', 'gestor-cartolas/', 'AKIAUFQVXUEY7ZY3HF6L', 'ss', 'k-leu-hdc-incoming', 'us-east-1', 'arn:aws:s3:::k-leu-hdc-incoming', NULL, NULL, 1, NOW(), NOW());

INSERT INTO `discos` (`id`, `proceso_id`, `driver`, `ruta`, `key`, `clave`, `nombre`, `region`, `url`, `puerto`, `tiempo`, `estado_id`, `created_at`, `updated_at`) 
VALUES (3, 36, 's3', 'cartolas-fecha/', 'AKIAUFQVXUEY7ZY3HF6L', 'xs', 'k-leu-hdc-incoming', 'us-east-1', 'arn:aws:s3:::k-leu-hdc-incoming', NULL, NULL, 1, NOW(), NOW());

ALTER TABLE `users`
	ADD COLUMN `google2fa_secret` TEXT NULL AFTER `requerimientos`;
    
ALTER TABLE `users`
	CHANGE COLUMN `metodo_doble_factor` `metodo_doble_factor` ENUM('email','sms','wsp','na','google') NULL DEFAULT 'na' COLLATE 'utf8mb4_unicode_ci' AFTER `doble_factor`;


