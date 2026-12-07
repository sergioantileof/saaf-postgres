-- Ajuste: RUT-DV/Índice del empleador (vía de cobro) en el JSON Cotización (mysql).
-- Para instalaciones que ya tienen los parámetros del proceso 50 en configuraciones.
-- Equivale a ejecutar de nuevo: php artisan form-reader:cotizacion-configurar  (más el paso 1).

START TRANSACTION;

-- 1) Patrones del dato "rut_empleador": se agregan títulos como "Identificación del lugar de cierre, empresa › Rut".
--    Sólo se cambia si el valor sigue siendo el original (no pisa ediciones propias).
UPDATE configuraciones SET valor = '%rut%empleador%,%rut%empresa%,%rut%entidad%pagadora%,%lugar%cierre%rut%,%empresa%rut%,%empleador%rut%'
WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'datos' AND atributo = 'rut_empleador'
  AND valor = '%rut%empleador%,%rut%empresa%,%rut%entidad%pagadora%';

-- 2) Dato nuevo: índice del empleador en un campo aparte ("... empresa › Índice").
INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: indice empleador', 'indice_empleador', '%lugar%cierre%indice%,%empresa%indice%,%empleador%indice%,%indice%empleador%,indice', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'indice_empleador');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: indice empleador', 'indice_empleador', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'indice_empleador');

COMMIT;

-- Verificación:
-- SELECT cobro_id, subgrupo, atributo, valor FROM configuraciones
-- WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND (atributo LIKE '%empleador' OR atributo IN ('indice_empleador')) ORDER BY cobro_id, subgrupo, atributo;
