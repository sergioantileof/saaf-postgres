

ALTER TABLE `deudas`
	ADD COLUMN `pagado` DOUBLE(15,4) NULL DEFAULT NULL AFTER `abono`,
	ADD COLUMN `comision_neta` DOUBLE(15,4) NULL DEFAULT NULL AFTER `pagado`,
	ADD COLUMN `comision_bruta` DOUBLE(15,4) NULL DEFAULT NULL AFTER `comision_neta`,
	ADD COLUMN `comision_total` DOUBLE(15,4) NULL DEFAULT NULL AFTER `comision_bruta`,
	ADD COLUMN `fecha_5` DATE NULL DEFAULT NULL AFTER `fecha_4`,
	ADD COLUMN `decimal_3` DECIMAL(20,6) NULL DEFAULT NULL AFTER `decimal_2`,
	ADD COLUMN `decimal_4` DECIMAL(20,6) NULL DEFAULT NULL AFTER `decimal_3`,
	ADD COLUMN `decimal_5` DECIMAL(20,6) NULL DEFAULT NULL AFTER `decimal_4`,
	ADD COLUMN `decimal_6` DECIMAL(20,6) NULL DEFAULT NULL AFTER `decimal_5`;


INSERT INTO `columnas` (`id`, `modulo`, `indice`, `titulo`, `nombre`, `posicion`, `nulo`, `tipo_dato`, `largo`, `matriz`, `formato`, `origen`, `valor_fijo`, `ancho`) 
VALUES (154, 'deudas', 103, 'Decimal 3', 'decimal_3', 103, 'si', 'decimal', 0, NULL, NULL, 'base', NULL, NULL);
INSERT INTO `columnas` (`id`, `modulo`, `indice`, `titulo`, `nombre`, `posicion`, `nulo`, `tipo_dato`, `largo`, `matriz`, `formato`, `origen`, `valor_fijo`, `ancho`) 
VALUES (155, 'deudas', 104, 'Decimal 4', 'decimal_4', 104, 'si', 'decimal', 0, NULL, NULL, 'base', NULL, NULL);
INSERT INTO `columnas` (`id`, `modulo`, `indice`, `titulo`, `nombre`, `posicion`, `nulo`, `tipo_dato`, `largo`, `matriz`, `formato`, `origen`, `valor_fijo`, `ancho`) 
VALUES (156, 'deudas', 105, 'Decimal 5', 'decimal_5', 105, 'si', 'decimal', 0, NULL, NULL, 'base', NULL, NULL);
INSERT INTO `columnas` (`id`, `modulo`, `indice`, `titulo`, `nombre`, `posicion`, `nulo`, `tipo_dato`, `largo`, `matriz`, `formato`, `origen`, `valor_fijo`, `ancho`) 
VALUES (157, 'deudas', 106, 'Decimal 6', 'decimal_6', 106, 'si', 'decimal', 0, NULL, NULL, 'base', NULL, NULL);
INSERT INTO `columnas` (`id`, `modulo`, `indice`, `titulo`, `nombre`, `posicion`, `nulo`, `tipo_dato`, `largo`, `matriz`, `formato`, `origen`, `valor_fijo`, `ancho`) 
VALUES (158, 'deudas', 107, 'Pagado', 'pagado', 107, 'si', 'numero', 0, NULL, NULL, 'base', NULL, NULL);
INSERT INTO `columnas` (`id`, `modulo`, `indice`, `titulo`, `nombre`, `posicion`, `nulo`, `tipo_dato`, `largo`, `matriz`, `formato`, `origen`, `valor_fijo`, `ancho`) 
VALUES (159, 'deudas', 108, 'Comisión Neta', 'comision_neta', 108, 'si', 'numero', 0, NULL, NULL, 'base', NULL, NULL);
INSERT INTO `columnas` (`id`, `modulo`, `indice`, `titulo`, `nombre`, `posicion`, `nulo`, `tipo_dato`, `largo`, `matriz`, `formato`, `origen`, `valor_fijo`, `ancho`) 
VALUES (160, 'deudas', 109, 'Comisión Bruta', 'comision_bruta', 109, 'si', 'numero', 0, NULL, NULL, 'base', NULL, NULL);
INSERT INTO `columnas` (`id`, `modulo`, `indice`, `titulo`, `nombre`, `posicion`, `nulo`, `tipo_dato`, `largo`, `matriz`, `formato`, `origen`, `valor_fijo`, `ancho`) 
VALUES (161, 'deudas', 110, 'Comisión Total', 'comision_total', 110, 'si', 'numero', 0, NULL, NULL, 'base', NULL, NULL);
INSERT INTO `columnas` (`id`, `modulo`, `indice`, `titulo`, `nombre`, `posicion`, `nulo`, `tipo_dato`, `largo`, `matriz`, `formato`, `origen`, `valor_fijo`, `ancho`) 
VALUES (162, 'deudas', 111, 'Fecha 5', 'fecha_5', 111, 'si', 'fecha', 0, NULL, NULL, 'base', NULL, NULL);

