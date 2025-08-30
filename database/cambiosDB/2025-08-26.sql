

INSERT INTO `permissions` VALUES (221, 'apigestion.lateral.clientes.listado', 'permite acceder al listado de clientes de las API', 'api-gestión', 'web', now(), now());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (221, 1);
INSERT INTO `permissions` VALUES (222, 'apigestion.lateral.tokens.listado', 'permite acceder al listado de tokens de las API', 'api-gestión', 'web', now(), now());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (222, 1);
INSERT INTO `permissions` VALUES (223, 'apigestion.lateral.crear.token', 'permite acceder a crear un token de las API', 'api-gestión', 'web', now(), now());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (223, 1);

DELETE FROM `cache` WHERE  `key`='spatie.permission.cache';

