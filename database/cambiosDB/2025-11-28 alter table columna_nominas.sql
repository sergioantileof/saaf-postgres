
ALTER TABLE `columna_nominas`
	CHANGE COLUMN `origen` `origen` ENUM('base','fijo','actualizar','autollenado','digitacion','visualizacion','base-poliza','base-cliente','base-recaudador','tabla-auxiliar','tabla-auxiliar-actualiza','actualizar-indice','base-historica') NOT NULL DEFAULT 'base' 
    COLLATE 'utf8mb4_unicode_ci' 
    AFTER `formateo_matriz`;

