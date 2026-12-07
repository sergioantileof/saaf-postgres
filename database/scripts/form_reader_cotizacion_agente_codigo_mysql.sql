-- Ajuste: código del agente en el JSON Cotización (mysql).
-- Para instalaciones que ya tienen los parámetros del proceso 50 en configuraciones.
-- Equivale a ejecutar de nuevo: php artisan form-reader:cotizacion-configurar  (más el paso 1).

START TRANSACTION;

-- 1) Patrones del dato "agente": se agregan los títulos "Agente › Código" y "Vendedor › Código".
--    Sólo se cambia si el valor sigue siendo el original (no pisa ediciones propias).
UPDATE configuraciones SET valor = '%codigo%agente%,%cod%agente%,%numero%agente%,%nro%agente%,%agente%codigo%,%vendedor%codigo%,%codigo%vendedor%,agente'
WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'datos' AND atributo = 'agente'
  AND valor = '%codigo%agente%,%cod%agente%,%numero%agente%,%nro%agente%,agente';

-- 2) Datos nuevos: título genérico del código ("Código") y contexto del agente.
INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: agente codigo', 'agente_codigo', 'codigo,cod,codigo vendedor,nro,numero', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'agente_codigo');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: agente codigo', 'agente_codigo', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'agente_codigo');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: agente contexto', 'agente_contexto', '%agente%,%vendedor%,%ejecutivo%venta%,%corredor%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'agente_contexto');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: agente contexto', 'agente_contexto', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'agente_contexto');

COMMIT;

-- Verificación:
-- SELECT cobro_id, subgrupo, atributo, valor FROM configuraciones
-- WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND (atributo LIKE 'agente%' OR atributo IN ('agente_codigo','agente_contexto')) ORDER BY cobro_id, subgrupo, atributo;
