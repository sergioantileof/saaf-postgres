DROP TABLE IF EXISTS `apis_accesos`;
CREATE TABLE `apis_accesos` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `cliente` VARCHAR(30) NOT NULL,
    `nombre` VARCHAR(30) NOT NULL,
    `token_type` VARCHAR(20) NOT NULL,
	`expires_in` INT(11) NOT NULL,    	
    `ext_expires_in` INT(11) NULL DEFAULT NULL,    
    `access_token` TEXT NOT NULL,
	`expired_at` TIMESTAMP NOT NULL,
    PRIMARY KEY (`id`) USING BTREE
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB;