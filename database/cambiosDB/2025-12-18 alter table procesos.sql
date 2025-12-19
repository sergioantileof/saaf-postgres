


ALTER TABLE `procesos` ADD COLUMN `reejecucion` ENUM('0','1') NULL DEFAULT '0' AFTER `user_id`;


-- UPDATE `dbsura01`.`procesos` SET `reejecucion`='1' WHERE  `id`=23;
-- UPDATE `dbsura01`.`procesos` SET `reejecucion`='1' WHERE  `id`=32;
-- UPDATE `dbsura01`.`procesos` SET `reejecucion`='1' WHERE  `id`=33;
UPDATE `dbsura01`.`procesos` SET `reejecucion`='1' WHERE  `id`=37;
UPDATE `dbsura01`.`procesos` SET `reejecucion`='1' WHERE  `id`=38;
UPDATE `dbsura01`.`procesos` SET `reejecucion`='1' WHERE  `id`=39;

