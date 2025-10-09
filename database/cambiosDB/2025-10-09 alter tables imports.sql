

ALTER TABLE `importadors`
	CHANGE COLUMN `modulo` `modulo` ENUM('deuda','creditos','emails','unificadores') NOT NULL COLLATE 'utf8mb4_unicode_ci' AFTER `formato`;




