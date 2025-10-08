

ALTER TABLE `apis_accesos`
	ADD COLUMN `limit` INT(11) NULL DEFAULT NULL AFTER `expired_at`;
    
    