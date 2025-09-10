

INSERT INTO `permissions` VALUES (229, 'nominas.subnominas.eliminar', 'permite acceder a eliminar subnómina y detalle importado', 'subnominas', 'web', NOW(), NOW());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (229, 1);
INSERT INTO `permissions` VALUES (230, 'monitor.procesos.aprobacion', 'permite acceder al botón para aprobar procesos', 'monitor', 'web', NOW(), NOW());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (230, 1);

DELETE FROM `cache` WHERE  `key`='spatie.permission.cache';

