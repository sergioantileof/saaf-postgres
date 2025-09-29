

ALTER TABLE `proceso_users`
	ADD COLUMN `procesousersable_id` BIGINT(20) UNSIGNED NULL DEFAULT NULL AFTER `user_id`,
	ADD COLUMN `procesousersable_type` VARCHAR(150) NULL DEFAULT NULL AFTER `procesousersable_id`;

-- UPDATE `dbzurich01`.`proceso_users` SET `procesousersable_id`=2, `procesousersable_type`='App\\Models\\Cobro' WHERE `id` = 1;
-- UPDATE `dbzurich01`.`proceso_users` SET `procesousersable_id`=1, `procesousersable_type`='App\\Models\\Cobro' WHERE `id` = 2;
-- UPDATE `dbzurich01`.`proceso_users` SET `procesousersable_id`=2, `procesousersable_type`='App\\Models\\Cobro' WHERE `id` = 3;

