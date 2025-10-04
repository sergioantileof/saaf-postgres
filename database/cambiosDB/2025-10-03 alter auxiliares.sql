

ALTER TABLE `auxiliares`
	ADD COLUMN `auxiliaresable_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL AFTER `valor_4`,
	ADD COLUMN `auxiliaresable_type` VARCHAR(150) NULL DEFAULT NULL AFTER `auxiliaresable_id`;
    
    