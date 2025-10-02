

ALTER TABLE `templates`
	CHANGE COLUMN `tipo` `tipo` ENUM('campaña-adjunto','campaña-email','campaña-sms','campaña-script') NOT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `id`;

ALTER TABLE `templates`
	CHANGE COLUMN `texto` `texto` MEDIUMTEXT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `archivo`;


