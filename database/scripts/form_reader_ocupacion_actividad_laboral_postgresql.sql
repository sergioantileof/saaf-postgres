-- Titular.Ocupacion desde "Detalle Actividad Laboral" (postgresql).
-- Si usa FORM_READER_AUX_PREFIJO, anteponga el prefijo al título 'ocupaciones'.

START TRANSACTION;

-- 1) Dato titular_ocupacion: "Detalle Actividad Laboral" primero (sólo si aún no está).
UPDATE configuraciones SET valor = CONCAT('%actividad%laboral%,', valor)
 WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50
   AND subgrupo = 'datos' AND atributo = 'titular_ocupacion'
   AND valor NOT LIKE '%actividad\%laboral%';

-- 2) Homologación del catálogo ocupaciones (valor_3 = nombres del formulario, separados por "|").
UPDATE auxiliares SET valor_3 = 'DOCENTE|PROFESORA' WHERE titulo = 'ocupaciones' AND valor_1 = '683';  -- PROFESOR

COMMIT;
