

ALTER TABLE `columna_nominas`
	ADD COLUMN `filtro_exportar` ENUM('0','1') NULL DEFAULT '0' AFTER `campo_cuadratura`;


