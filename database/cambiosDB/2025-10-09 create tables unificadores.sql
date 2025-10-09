

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `unificadores_clientes`;
CREATE TABLE `unificadores_clientes` (
	id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	titulo VARCHAR(100) NOT NULL,
	user_id BIGINT(20) UNSIGNED NOT NULL,
    cobro_id BIGINT(20) UNSIGNED NOT NULL,
	created_at TIMESTAMP NULL DEFAULT NULL,
	updated_at TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`) USING BTREE,
INDEX `unificadores_clientes_user_id_foreign` (`user_id`) USING BTREE,
INDEX `unificadores_clientes_cobro_id_foreign` (`cobro_id`) USING BTREE,
CONSTRAINT `unificador_clientes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
CONSTRAINT `unificador_clientes_cobro_id_foreign` FOREIGN KEY (`cobro_id`) REFERENCES `cobros` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=INNODB;


DROP TABLE IF EXISTS `unificadores_archivos`;
CREATE TABLE `unificadores_archivos` (
	id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	titulo VARCHAR(50) NOT NULL,
	nombre VARCHAR(120) NOT NULL,
	validacion ENUM('archivo','inicio') NOT NULL,
    formato ENUM('excel','txt','cvs') NOT NULL,
    delimitador ENUM('punto-coma','coma','no-aplica','ancho-fijo') NOT NULL,
	unificador_clientes_id BIGINT(20) UNSIGNED NOT NULL,
	disco_id BIGINT(20) UNSIGNED NOT NULL,
    user_id BIGINT(20) UNSIGNED NOT NULL,
	created_at TIMESTAMP NULL DEFAULT NULL,
	updated_at TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`) USING BTREE,
INDEX `unificadores_archivos_unificador_clientes_id_foreign` (`unificador_clientes_id`) USING BTREE,
INDEX `unificadores_archivos_disco_id_foreign` (`disco_id`) USING BTREE,
INDEX `unificadores_archivos_user_id_foreign` (`user_id`) USING BTREE,
CONSTRAINT `unificadores_archivos_unificador_clientes_id_foreign` FOREIGN KEY (`unificador_clientes_id`) REFERENCES `unificadores_clientes` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
CONSTRAINT `unificadores_archivos_disco_id_foreign` FOREIGN KEY (`disco_id`) REFERENCES `discos` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
CONSTRAINT `unificadores_archivos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=INNODB;


DROP TABLE IF EXISTS `unificadores_columnas`;
CREATE TABLE `unificadores_columnas` (
	id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	columna_id BIGINT(20) UNSIGNED NOT NULL,
    columna_nomina_id BIGINT(20) UNSIGNED NULL DEFAULT NULL,
	titulo VARCHAR(50) NOT NULL,
	tipo_dato VARCHAR(10) NOT NULL,
  	indice INT(11) NOT NULL COMMENT 'Si es carga Excel: ingresar letra de la columna; si es txt ingresar numero de la columna',
	formateo_entrada VARCHAR(200) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
	formateo_salida VARCHAR(200) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
    inicio INT(11) NULL DEFAULT NULL,
	ancho INT(11) NULL DEFAULT NULL COMMENT 'el numero indica el largo del campo, el cual se puede rellenar',
	campo_modelo VARCHAR(50) NOT NULL,    
	unificador_archivos_id BIGINT(20) UNSIGNED NOT NULL,
	user_id BIGINT(20) UNSIGNED NOT NULL,
	created_at TIMESTAMP NULL DEFAULT NULL,
	updated_at TIMESTAMP NULL DEFAULT NULL,
PRIMARY KEY (`id`) USING BTREE,
INDEX `unificadores_columnas_columna_id_foreign` (`columna_id`) USING BTREE,
INDEX `unificadores_columnas_columna_nomina_id_foreign` (`columna_nomina_id`) USING BTREE,
INDEX `unificadores_columnas_unificador_archivos_id_foreign` (`unificador_archivos_id`) USING BTREE,
INDEX `unificadores_columnas_user_id_foreign` (`user_id`) USING BTREE,
CONSTRAINT `unificadores_columnas_columna_id_foreign` FOREIGN KEY (`columna_id`) REFERENCES `columnas` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
CONSTRAINT `unificadores_columnas_columna_nomina_id_foreign` FOREIGN KEY (`columna_nomina_id`) REFERENCES `columna_nominas` (`id`) ON UPDATE RESTRICT ON DELETE SET NULL,
CONSTRAINT `unificadores_columnas_unificador_archivos_id_foreign` FOREIGN KEY (`unificador_archivos_id`) REFERENCES `unificadores_archivos` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT,
CONSTRAINT `unificadores_columnas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE RESTRICT ON DELETE RESTRICT
)COLLATE='utf8mb4_unicode_ci' ENGINE=INNODB;


DROP TABLE IF EXISTS `unificadores_datos`;
CREATE TABLE `unificadores_datos` (
	id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
	fecha DATE NOT NULL,
   ciclo VARCHAR(150) NOT NULL,
	codigo VARCHAR(25) NOT NULL,
	archivo VARCHAR(150) NOT NULL,
	atributo_01 VARCHAR(40) NULL DEFAULT NULL,
	atributo_02 VARCHAR(40) NULL DEFAULT NULL,
	atributo_03 VARCHAR(40) NULL DEFAULT NULL,
	atributo_04 VARCHAR(40) NULL DEFAULT NULL,
	atributo_05 VARCHAR(40) NULL DEFAULT NULL,
	atributo_06 VARCHAR(40) NULL DEFAULT NULL,
	atributo_07 VARCHAR(40) NULL DEFAULT NULL,
	atributo_08 VARCHAR(40) NULL DEFAULT NULL,
	atributo_09 VARCHAR(40) NULL DEFAULT NULL,
	atributo_10 VARCHAR(40) NULL DEFAULT NULL,
	atributo_11 VARCHAR(40) NULL DEFAULT NULL,
	atributo_12 VARCHAR(40) NULL DEFAULT NULL,
	atributo_13 VARCHAR(40) NULL DEFAULT NULL,
	atributo_14 VARCHAR(40) NULL DEFAULT NULL,
	atributo_15 VARCHAR(40) NULL DEFAULT NULL,
	atributo_16 VARCHAR(40) NULL DEFAULT NULL,
	atributo_17 VARCHAR(40) NULL DEFAULT NULL,
	atributo_18 VARCHAR(40) NULL DEFAULT NULL,
	atributo_19 VARCHAR(40) NULL DEFAULT NULL,
	atributo_20 VARCHAR(40) NULL DEFAULT NULL,
	atributo_21 VARCHAR(40) NULL DEFAULT NULL,
	atributo_22 VARCHAR(40) NULL DEFAULT NULL,
	atributo_23 VARCHAR(40) NULL DEFAULT NULL,
	atributo_24 VARCHAR(40) NULL DEFAULT NULL,
	atributo_25 VARCHAR(40) NULL DEFAULT NULL,
	atributo_26 VARCHAR(40) NULL DEFAULT NULL,
	atributo_27 VARCHAR(40) NULL DEFAULT NULL,
	atributo_28 VARCHAR(40) NULL DEFAULT NULL,
	atributo_29 VARCHAR(40) NULL DEFAULT NULL,
	atributo_30 VARCHAR(40) NULL DEFAULT NULL,
	atributo_31 VARCHAR(40) NULL DEFAULT NULL,
	atributo_32 VARCHAR(40) NULL DEFAULT NULL,
	atributo_33 VARCHAR(40) NULL DEFAULT NULL,
	atributo_34 VARCHAR(40) NULL DEFAULT NULL,
	atributo_35 VARCHAR(40) NULL DEFAULT NULL,
	atributo_36 VARCHAR(40) NULL DEFAULT NULL,
	atributo_37 VARCHAR(40) NULL DEFAULT NULL,
	atributo_38 VARCHAR(40) NULL DEFAULT NULL,
	atributo_39 VARCHAR(40) NULL DEFAULT NULL,
	atributo_40 VARCHAR(40) NULL DEFAULT NULL,
	atributo_41 VARCHAR(40) NULL DEFAULT NULL,
	atributo_42 VARCHAR(40) NULL DEFAULT NULL,
	atributo_43 VARCHAR(40) NULL DEFAULT NULL,
	atributo_44 VARCHAR(40) NULL DEFAULT NULL,
	atributo_45 VARCHAR(40) NULL DEFAULT NULL,
	atributo_46 VARCHAR(40) NULL DEFAULT NULL,
	atributo_47 VARCHAR(40) NULL DEFAULT NULL,
	atributo_48 VARCHAR(40) NULL DEFAULT NULL,
	atributo_49 VARCHAR(40) NULL DEFAULT NULL,
	atributo_50 VARCHAR(40) NULL DEFAULT NULL,
	atributo_51 VARCHAR(40) NULL DEFAULT NULL,
	atributo_52 VARCHAR(40) NULL DEFAULT NULL,
	atributo_53 VARCHAR(40) NULL DEFAULT NULL,
	atributo_54 VARCHAR(40) NULL DEFAULT NULL,
	atributo_55 VARCHAR(40) NULL DEFAULT NULL,
	atributo_56 VARCHAR(40) NULL DEFAULT NULL,
	atributo_57 VARCHAR(40) NULL DEFAULT NULL,
	atributo_58 VARCHAR(40) NULL DEFAULT NULL,
	atributo_59 VARCHAR(40) NULL DEFAULT NULL,
	atributo_60 VARCHAR(40) NULL DEFAULT NULL,
	atributo_61 VARCHAR(100) NULL DEFAULT NULL,
	atributo_62 VARCHAR(100) NULL DEFAULT NULL,
	atributo_63 VARCHAR(100) NULL DEFAULT NULL,
	atributo_64 VARCHAR(100) NULL DEFAULT NULL,
	atributo_65 VARCHAR(100) NULL DEFAULT NULL,
	atributo_66 VARCHAR(100) NULL DEFAULT NULL,
	atributo_67 VARCHAR(100) NULL DEFAULT NULL,
	atributo_68 VARCHAR(100) NULL DEFAULT NULL,
	atributo_69 VARCHAR(100) NULL DEFAULT NULL,
	atributo_70 VARCHAR(100) NULL DEFAULT NULL,
PRIMARY KEY (`id`) USING BTREE    
);


SET FOREIGN_KEY_CHECKS = 1;


