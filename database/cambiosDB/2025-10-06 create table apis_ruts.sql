

DROP TABLE IF EXISTS `apis_ruts`;

CREATE TABLE `apis_ruts` (
	`id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
    `rut` BIGINT(20) NOT NULL,
    `dv` CHAR(1) NULL DEFAULT NULL,
    `estado` ENUM('0','1','2'),
	`fecha` TIMESTAMP NOT NULL,
    PRIMARY KEY (`id`) USING BTREE
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB;
