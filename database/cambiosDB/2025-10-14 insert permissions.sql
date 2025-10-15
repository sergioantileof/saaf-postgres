INSERT INTO `permissions` VALUES (237, 'nominas.subnominas.activas', 'permite acceder al listado de todas las subnóminas activas', 'subnóminas', 'web', NOW(), NOW());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (237, 1);
INSERT INTO `permissions` VALUES (238, 'nominas.subnominas.activas.informes', 'permite acceder al listado de informes configurados', 'subnóminas', 'web', NOW(), NOW());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (238, 1);
DELETE FROM `cache` WHERE  `key`='spatie.permission.cache';