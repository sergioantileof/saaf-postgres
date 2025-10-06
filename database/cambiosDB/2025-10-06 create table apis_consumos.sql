

DROP TABLE IF EXISTS `consumos_apis`;

DROP TABLE IF EXISTS `apis_consumos`;
CREATE TABLE `apis_consumos` (
    `cliente` VARCHAR(30) NOT NULL,
    `nombre` VARCHAR(30) NOT NULL,
    `codigo_1` VARCHAR(20) NOT NULL,
	`codigo_2` VARCHAR(20) NULL DEFAULT NULL,    	
    `codigo_3` VARCHAR(20) NULL DEFAULT NULL,    
    `endpoint` VARCHAR(255) NULL DEFAULT NULL,    
	`fecha` TIMESTAMP NOT NULL,
	`resultado_estado` VARCHAR(5) NOT NULL,
	`resultado_texto` TEXT NULL DEFAULT NULL
)COLLATE='utf8mb4_unicode_ci' ENGINE=InnoDB;



