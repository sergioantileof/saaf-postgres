
SELECT * FROM importadors;


UPDATE `importadors` SET `modulo`='creditos' WHERE  `id`=3;

INSERT INTO `importadors` (`id`, `titulo`, `frecuencia`, `ejecucion`, `formato`, `modulo`, `ruta_vista`, `ruta_parametro`, `descripcion`, `campo_cuenta`, `estado_id`, `cobro_id`, `user_id`, `empresa_id`, `created_at`, `updated_at`) 
VALUES (12, 'exportar cartola del día', '1', 's3', 'excel', 'creditos', 'agenda.cartola.dia.form', '0', 'exportar cartola del día', 0, 0, 1, 1, 1, NOW(), NOW());


INSERT INTO `procesos` (`id`, `modulo`, `titulo`, `indice`, `nombre`, `ruta`, `user_id`) 
VALUES (35, 'cartolas', 'importar cartolas bancarias', 35, 'importar_cartolas_bancarias', '\\App\\Helpers', 1);
INSERT INTO `procesos` (`id`, `modulo`, `titulo`, `indice`, `nombre`, `ruta`, `user_id`) 
VALUES (36, 'cartolas', 'exportar cartolas bancarias diarias', 36, 'exportar_cartolas_bancarias_diarias', '\\App\\Helpers', 1);

INSERT INTO `proceso_seleccionados` (`id`, `modulo`, `cobro_id`, `proceso_id`, `indice`, `titulo`, `procesable_id`, `procesable_type`, `estado_id`, `created_at`, `updated_at`) 
VALUES (35, 'cartolas', 1, 35, 35, 'importar cartolas bancarias', 35, 'App\\Model\\Procesos', 1, NOW(), NOW());
INSERT INTO `proceso_seleccionados` (`id`, `modulo`, `cobro_id`, `proceso_id`, `indice`, `titulo`, `procesable_id`, `procesable_type`, `estado_id`, `created_at`, `updated_at`) 
VALUES (36, 'cartolas', 1, 36, 36, 'exportar cartolas bancarias diarias', 36, 'App\\Model\\Procesos', 1, NOW(), NOW());

INSERT INTO `permissions` VALUES (219, 'apigestion.lateral', 'permite acceder a administracion de las API', 'api-gestión', 'web', now(), now());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (219, 1);
INSERT INTO `permissions` VALUES (220, 'apigestion.lateral.crear.cliente', 'permite acceder a administracion de las API', 'api-gestión', 'web', now(), now());
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES (220, 1);
DELETE FROM `cache` WHERE  `key`='spatie.permission.cache';


