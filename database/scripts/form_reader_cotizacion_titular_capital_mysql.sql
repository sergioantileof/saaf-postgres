-- Ajuste: nombre completo del titular y capital en el JSON Cotización (mysql).
-- Para instalaciones que ya tienen los parámetros del proceso 50 en configuraciones.
-- Equivale a ejecutar de nuevo: php artisan form-reader:cotizacion-configurar  (más el paso 1).

START TRANSACTION;

-- Parámetros nuevos: campo "Nombre Completo" del titular, posición del apellido paterno (general.paterno_posicion)\n--    y exclusiones del dato "cobertura" (capital, moneda, prima, tope).
-- Sólo agrega filas (no modifica las existentes).
INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'general', 'text', 'Nombre completo: posición del apellido paterno', 'paterno_posicion', 'ultima', 'ultima,penultima', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'general' AND c.atributo = 'paterno_posicion');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: titular nombre completo', 'titular_nombre_completo', '%titular%nombre%completo%,%asegurado%nombre%completo%,%nombre%completo%,%nombres%y%apellidos%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'titular_nombre_completo');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_excluir', 'textArray', 'Excluir: titular nombre completo', 'titular_nombre_completo', '%contratante%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_excluir' AND c.atributo = 'titular_nombre_completo');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: titular nombre completo', 'titular_nombre_completo', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'titular_nombre_completo');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_excluir', 'textArray', 'Excluir: cobertura', 'cobertura', '%capital%,%moneda%,%prima%,%tope%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_excluir' AND c.atributo = 'cobertura');

COMMIT;

-- Verificación:
-- SELECT cobro_id, subgrupo, atributo, valor FROM configuraciones
-- WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND (atributo LIKE '%nombre%completo' OR atributo IN ('titular_nombre_completo','paterno_posicion','cobertura')) ORDER BY cobro_id, subgrupo, atributo;
