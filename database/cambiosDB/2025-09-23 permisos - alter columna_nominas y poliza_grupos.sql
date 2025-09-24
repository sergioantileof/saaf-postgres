
INSERT INTO `permissions` VALUES (231, 'nominas.subnominas.proceso.api.personas', 'permite acceder al botón para agendar el proceso de llenado de datos por API', 'subnominas', 'web', NOW(), NOW());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (231, 1);
DELETE FROM `cache` WHERE  `key`='spatie.permission.cache';


ALTER TABLE `columna_nominas`
	ADD COLUMN `actualizar` ENUM('0','1') NULL DEFAULT '0' AFTER `auxiliar_campo`,
	ADD COLUMN `actualizar_campo` VARCHAR(25) NULL DEFAULT NULL AFTER `actualizar`;

ALTER TABLE `poliza_grupos`
	CHANGE COLUMN `prorrateo` `prorrateo` DECIMAL(7,4) NULL DEFAULT '0.0000' AFTER `capital`;
