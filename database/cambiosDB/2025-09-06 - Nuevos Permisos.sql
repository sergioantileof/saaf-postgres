
INSERT INTO `permissions` VALUES (226, 'soporte.lateral', 'permite acceder al menú de Soporte', 'soporte', 'web', NOW(), NOW());
INSERT INTO `permissions` VALUES (227, 'soporte.lateral.chat.bandeja.administrador', 'permite acceder a la bandeja de chat del administrador', 'soporte', 'web', NOW(), NOW());
INSERT INTO `permissions` VALUES (228, 'soporte.lateral.chat.bandeja.usuario', 'permite acceder a la bandeja de chat del visitante', 'soporte', 'web', NOW(), NOW());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (226, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (227, 1);
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (228, 1);
DELETE FROM `cache` WHERE  `key`='spatie.permission.cache';

