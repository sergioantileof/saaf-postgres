

ALTER TABLE `cobros`
	ADD COLUMN `estado_id` BIGINT(20) NULL DEFAULT '1' AFTER `driver_sms`;

UPDATE `columna_nominas` SET `nulo`='no' WHERE `nulo`='';


INSERT INTO `permissions` VALUES (224, 'nominas.clonar', 'permite clonar la nómina', 'cobros', 'web', NOW(), NOW());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (224, 1);
INSERT INTO `permissions` VALUES (225, 'nominas.configuracion.clonar', 'permite clonar la configuración de la nómina', 'cobros', 'web', NOW(), NOW());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (225, 1);
DELETE FROM `cache` WHERE  `key`='spatie.permission.cache';


