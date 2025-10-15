

ALTER TABLE `cobros_parametros`
	ADD COLUMN `agrupador_alto` VARCHAR(40) NULL DEFAULT NULL AFTER `observacion_importacion`,
	ADD COLUMN `agrupador_medio` VARCHAR(40) NULL DEFAULT NULL AFTER `agrupador_alto`,
	ADD COLUMN `agrupador_bajo` VARCHAR(40) NULL DEFAULT NULL AFTER `agrupador_medio`;
