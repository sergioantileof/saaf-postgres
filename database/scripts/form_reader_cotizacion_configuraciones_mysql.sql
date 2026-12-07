-- Parámetros del JSON Cotización (OCR) en la tabla configuraciones (mysql).
-- Alternativa al comando: php artisan form-reader:cotizacion-configurar
--
-- Crea las filas para cada nómina que tenga el proceso 50 activo en proceso_seleccionados
-- (proceso_id = 50, cobro_id = la nómina, empresa_id = la de la asociación). No requiere variables.
-- Usa los valores por defecto: TipoVentaID, TipoFlujoID, TipoPlanID e IdOperaciones quedan vacíos
-- (el comando, en cambio, copia los valores actuales de config/form_reader_cotizacion.php y del .env).
-- Sólo inserta los parámetros que faltan: se puede ejecutar más de una vez.

START TRANSACTION;

-- 1) Filas de la versión anterior (sin proceso ni nómina): se asignan a la primera nómina
--    de su empresa asociada al proceso 50, conservando los valores ya editados.
UPDATE configuraciones
SET proceso_id = 50,
    cobro_id = (SELECT ps.cobro_id FROM proceso_seleccionados ps
                WHERE ps.proceso_id = 50 AND ps.estado_id = 1 AND ps.empresa_id = configuraciones.empresa_id
                ORDER BY ps.id LIMIT 1)
WHERE grupo = 'form_reader_cotizacion' AND proceso_id IS NULL AND cobro_id IS NULL
  AND EXISTS (SELECT 1 FROM proceso_seleccionados ps
              WHERE ps.proceso_id = 50 AND ps.estado_id = 1 AND ps.empresa_id = configuraciones.empresa_id);

-- 2) Parámetros que faltan, para cada nómina asociada al proceso 50.
INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'fijos', 'number', 'Id origen cotización (1035 = Venta_OCR)', 'IdOrigenCotizacion', '1035', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'fijos' AND c.atributo = 'IdOrigenCotizacion');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'fijos', 'number', 'Actividad riesgosa (el modelo sólo acepta -1)', 'ActividadRiesgosa', '-1', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'fijos' AND c.atributo = 'ActividadRiesgosa');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'fijos', 'boolean', 'Consentimiento segunda póliza (si no viene)', 'ConsentimientoSegundaPoliza', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'fijos' AND c.atributo = 'ConsentimientoSegundaPoliza');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'fijos', 'text', 'Foto titular', 'FotoTitular', '0', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'fijos' AND c.atributo = 'FotoTitular');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'fijos', 'text', 'Foto frente cédula', 'FotoFrente', '0', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'fijos' AND c.atributo = 'FotoFrente');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'fijos', 'text', 'Foto dorso cédula', 'FotoDorso', '0', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'fijos' AND c.atributo = 'FotoDorso');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'por_defecto', 'number', 'Tipo venta por defecto (ej. 1004 nueva contratación)', 'TipoVentaID', NULL, NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'por_defecto' AND c.atributo = 'TipoVentaID');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'por_defecto', 'number', 'Tipo flujo por defecto (ej. 1011 tradicional presencial)', 'TipoFlujoID', NULL, NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'por_defecto' AND c.atributo = 'TipoFlujoID');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'por_defecto', 'number', 'Tipo plan por defecto (ej. 648 tradicional)', 'TipoPlanID', NULL, NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'por_defecto' AND c.atributo = 'TipoPlanID');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'por_defecto', 'number', 'Id operaciones por defecto', 'IdOperaciones', NULL, NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'por_defecto' AND c.atributo = 'IdOperaciones');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'general', 'boolean', 'Glosas de los objetos {TipoID, Glosa} en mayúsculas', 'glosa_mayusculas', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'general' AND c.atributo = 'glosa_mayusculas');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'general', 'boolean', 'Incluir beneficiarios en el JSON', 'incluir_beneficiarios', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'general' AND c.atributo = 'incluir_beneficiarios');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'general', 'textArray', 'Títulos que no son del titular (patrones)', 'excluir_titular', '%dependiente%,%beneficiario%,%empleador%,%empresa%,%agente%,%fila%,%conyuge%,%hijo%,%carga%,%asegurado%adicional%,%grupo%familiar%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'general' AND c.atributo = 'excluir_titular');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'general', 'textArray', 'Datos obligatorios (se informan en Errores)', 'obligatorios', 'Titular.Rut,Titular.Nombre,Titular.ApellidoPaterno,Titular.FechaNacimiento,Titular.Sexo.TipoID,Cotizacion.Plan.ID,TipoVentaID,TipoFlujoID,ViaCobro.TipoVia.TipoID', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'general' AND c.atributo = 'obligatorios');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'general', 'text', 'Nombre completo: posición del apellido paterno', 'paterno_posicion', 'ultima', 'ultima,penultima', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'general' AND c.atributo = 'paterno_posicion');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'dss', 'text', 'DSS: pregunta de previsión', 'prevision_pregunta', 'Previsión de salud', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'dss' AND c.atributo = 'prevision_pregunta');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'dss', 'text', 'DSS: pregunta de tramo Fonasa', 'tramo_pregunta', 'Tramo Fonasa', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'dss' AND c.atributo = 'tramo_pregunta');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'dss', 'text', 'DSS: texto de alternativa marcada', 'marcado', ':selected:', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'dss' AND c.atributo = 'marcado');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'dss', 'number', 'DSS: id alternativa ISAPRE (previsión no encontrada)', 'isapre_id', '30', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'dss' AND c.atributo = 'isapre_id');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'dss', 'number', 'DSS: id alternativa de peso', 'peso_id', '1', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'dss' AND c.atributo = 'peso_id');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'dss', 'text', 'DSS: pregunta de peso', 'peso_pregunta', 'IMC', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'dss' AND c.atributo = 'peso_pregunta');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'dss', 'text', 'DSS: descripción de la alternativa de peso', 'peso_alternativa', 'Cm', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'dss' AND c.atributo = 'peso_alternativa');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'dss', 'number', 'DSS: id alternativa de estatura', 'estatura_id', '2', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'dss' AND c.atributo = 'estatura_id');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'dss', 'text', 'DSS: pregunta de estatura', 'estatura_pregunta', 'IMC', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'dss' AND c.atributo = 'estatura_pregunta');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'dss', 'text', 'DSS: descripción de la alternativa de estatura', 'estatura_alternativa', 'Kg', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'dss' AND c.atributo = 'estatura_alternativa');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: titular rut', 'titular_rut', '%rut%titular%,%rut%asegurado%,%rut%contratante%,rut,%rut%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'titular_rut');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: titular rut', 'titular_rut', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'titular_rut');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: titular documento', 'titular_documento', '%numero%documento%,%n%documento%,%numero%serie%,%serie%,%documento%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'titular_documento');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: titular documento', 'titular_documento', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'titular_documento');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: titular nombres', 'titular_nombres', '%nombres%,nombre,%nombre%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'titular_nombres');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_excluir', 'textArray', 'Excluir: titular nombres', 'titular_nombres', '%apellido%,%completo%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_excluir' AND c.atributo = 'titular_nombres');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: titular nombres', 'titular_nombres', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'titular_nombres');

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
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: titular apellido paterno', 'titular_apellido_paterno', '%apellido%paterno%,%primer%apellido%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'titular_apellido_paterno');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: titular apellido paterno', 'titular_apellido_paterno', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'titular_apellido_paterno');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: titular apellido materno', 'titular_apellido_materno', '%apellido%materno%,%segundo%apellido%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'titular_apellido_materno');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: titular apellido materno', 'titular_apellido_materno', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'titular_apellido_materno');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: titular fecha nacimiento', 'titular_fecha_nacimiento', '%fecha%nacimiento%,%nacimiento%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'titular_fecha_nacimiento');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: titular fecha nacimiento', 'titular_fecha_nacimiento', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'titular_fecha_nacimiento');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: titular sexo', 'titular_sexo', '%sexo%,%genero%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'titular_sexo');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: titular sexo', 'titular_sexo', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'titular_sexo');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: titular estado civil', 'titular_estado_civil', '%estado%civil%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'titular_estado_civil');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: titular estado civil', 'titular_estado_civil', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'titular_estado_civil');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: titular ocupacion', 'titular_ocupacion', '%ocupacion%,%profesion%,%oficio%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'titular_ocupacion');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: titular ocupacion', 'titular_ocupacion', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'titular_ocupacion');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: telefono', 'telefono', '%celular%,%telefono%,%fono%,%movil%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'telefono');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: telefono', 'telefono', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'telefono');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: email', 'email', '%email%,%e mail%,%correo%,%mail%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'email');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: email', 'email', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'email');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: calle', 'calle', '%calle%,%direccion%,%domicilio%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'calle');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_excluir', 'textArray', 'Excluir: calle', 'calle', '%numero%,%n,%nro%,%depto%,%comuna%,%region%,%ciudad%,%correo%,%electronica%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_excluir' AND c.atributo = 'calle');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: calle', 'calle', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'calle');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: numero', 'numero', '%numero%calle%,%numero%domicilio%,%numero%direccion%,%calle% n,%domicilio% n,%direccion% n,%calle%nro%,numero,nro,n', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'numero');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_excluir', 'textArray', 'Excluir: numero', 'numero', '%documento%,%serie%,%cuenta%,%poliza%,%empleado%,%agente%,%telefono%,%celular%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_excluir' AND c.atributo = 'numero');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: numero', 'numero', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'numero');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: comuna', 'comuna', '%comuna%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'comuna');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: comuna', 'comuna', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'comuna');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: region', 'region', '%region%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'region');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: region', 'region', 'true', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'region');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: capital', 'capital', '%capital%,%monto%asegurado%,%suma%asegurada%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'capital');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: capital', 'capital', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'capital');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: prima', 'prima', '%prima%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'prima');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: prima', 'prima', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'prima');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: plan', 'plan', '%plan%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'plan');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_excluir', 'textArray', 'Excluir: plan', 'plan', '%tipo%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_excluir' AND c.atributo = 'plan');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: plan', 'plan', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'plan');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: tipo plan', 'tipo_plan', '%tipo%de%plan%,%tipo%plan%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'tipo_plan');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: tipo plan', 'tipo_plan', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'tipo_plan');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: cobertura', 'cobertura', '%cobertura%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'cobertura');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_excluir', 'textArray', 'Excluir: cobertura', 'cobertura', '%capital%,%moneda%,%prima%,%tope%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_excluir' AND c.atributo = 'cobertura');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: cobertura', 'cobertura', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'cobertura');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: forma pago', 'forma_pago', '%forma%de%pago%,%via%de%cobro%,%medio%de%pago%,%tipo%via%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'forma_pago');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: forma pago', 'forma_pago', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'forma_pago');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: rut empleador', 'rut_empleador', '%rut%empleador%,%rut%empresa%,%rut%entidad%pagadora%,%lugar%cierre%rut%,%empresa%rut%,%empleador%rut%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'rut_empleador');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: rut empleador', 'rut_empleador', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'rut_empleador');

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

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: numero cuenta', 'numero_cuenta', '%numero%cuenta%,%n%cuenta%,%nro%cuenta%,%cuenta%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'numero_cuenta');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_excluir', 'textArray', 'Excluir: numero cuenta', 'numero_cuenta', '%tipo%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_excluir' AND c.atributo = 'numero_cuenta');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: numero cuenta', 'numero_cuenta', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'numero_cuenta');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: banco', 'banco', '%banco%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'banco');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: banco', 'banco', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'banco');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: numero empleado', 'numero_empleado', '%numero%empleado%,%n%empleado%,%codigo%empleado%,%ficha%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'numero_empleado');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: numero empleado', 'numero_empleado', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'numero_empleado');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: agente', 'agente', '%codigo%agente%,%cod%agente%,%numero%agente%,%nro%agente%,%agente%codigo%,%vendedor%codigo%,%codigo%vendedor%,agente', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'agente');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: agente', 'agente', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'agente');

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

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: id operaciones', 'id_operaciones', '%id%operaciones%,%operaciones%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'id_operaciones');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: id operaciones', 'id_operaciones', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'id_operaciones');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: fecha cotizacion', 'fecha_cotizacion', '%fecha%cotizacion%,%fecha%solicitud%,%fecha%propuesta%,%fecha%firma%,fecha', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'fecha_cotizacion');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: fecha cotizacion', 'fecha_cotizacion', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'fecha_cotizacion');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: tipo venta', 'tipo_venta', '%tipo%venta%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'tipo_venta');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: tipo venta', 'tipo_venta', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'tipo_venta');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: tipo flujo', 'tipo_flujo', '%tipo%flujo%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'tipo_flujo');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: tipo flujo', 'tipo_flujo', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'tipo_flujo');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: consentimiento segunda poliza', 'consentimiento_segunda_poliza', '%consentimiento%segunda%poliza%,%segunda%poliza%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'consentimiento_segunda_poliza');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: consentimiento segunda poliza', 'consentimiento_segunda_poliza', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'consentimiento_segunda_poliza');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: prevision', 'prevision', '%prevision%,%sistema%salud%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'prevision');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_excluir', 'textArray', 'Excluir: prevision', 'prevision', '%tramo%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_excluir' AND c.atributo = 'prevision');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: prevision', 'prevision', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'prevision');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: tramo fonasa', 'tramo_fonasa', '%tramo%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'tramo_fonasa');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: tramo fonasa', 'tramo_fonasa', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'tramo_fonasa');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: peso', 'peso', '%peso%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'peso');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: peso', 'peso', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'peso');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos', 'textArray', 'Patrones: estatura', 'estatura', '%estatura%,%altura%,%talla%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos' AND c.atributo = 'estatura');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'datos_titular', 'boolean', 'Es dato del titular: estatura', 'estatura', 'false', 'true,false', 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'datos_titular' AND c.atributo = 'estatura');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'grupos', 'textArray', 'Títulos del grupo: dependientes', 'dependientes', '%dependiente%,%asegurado%adicional%,%carga%,%grupo%familiar%,%asegurados%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'grupos' AND c.atributo = 'dependientes');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'grupos', 'textArray', 'Títulos del grupo: beneficiarios', 'beneficiarios', '%beneficiario%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'grupos' AND c.atributo = 'beneficiarios');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'columnas_grupo', 'textArray', 'Columna de grupo: rut', 'rut', '%rut%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'columnas_grupo' AND c.atributo = 'rut');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'columnas_grupo', 'textArray', 'Columna de grupo: apellido paterno', 'apellido_paterno', '%apellido%paterno%,%primer%apellido%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'columnas_grupo' AND c.atributo = 'apellido_paterno');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'columnas_grupo', 'textArray', 'Columna de grupo: apellido materno', 'apellido_materno', '%apellido%materno%,%segundo%apellido%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'columnas_grupo' AND c.atributo = 'apellido_materno');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'columnas_grupo', 'textArray', 'Columna de grupo: nombre', 'nombre', '%nombres%,%nombre%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'columnas_grupo' AND c.atributo = 'nombre');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'columnas_grupo', 'textArray', 'Columna de grupo: fecha nacimiento', 'fecha_nacimiento', '%fecha%nacimiento%,%nacimiento%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'columnas_grupo' AND c.atributo = 'fecha_nacimiento');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'columnas_grupo', 'textArray', 'Columna de grupo: sexo', 'sexo', '%sexo%,%genero%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'columnas_grupo' AND c.atributo = 'sexo');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'columnas_grupo', 'textArray', 'Columna de grupo: tipo asegurado', 'tipo_asegurado', '%tipo%asegurado%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'columnas_grupo' AND c.atributo = 'tipo_asegurado');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'columnas_grupo', 'textArray', 'Columna de grupo: parentesco', 'parentesco', '%parentesco%,%relacion%,%vinculo%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'columnas_grupo' AND c.atributo = 'parentesco');

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_cotizacion', 'columnas_grupo', 'textArray', 'Columna de grupo: porcentaje', 'porcentaje', '%porcentaje%,%participacion%', NULL, 50, ps.cobro_id, NULL, ps.empresa_id
FROM (SELECT DISTINCT cobro_id, empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) ps
WHERE NOT EXISTS (SELECT 1 FROM configuraciones c WHERE c.grupo = 'form_reader_cotizacion' AND c.proceso_id = 50 AND c.cobro_id = ps.cobro_id
                  AND c.empresa_id = ps.empresa_id AND c.subgrupo = 'columnas_grupo' AND c.atributo = 'porcentaje');

COMMIT;

-- Verificación: filas por nómina (deben ser 122)
-- SELECT cobro_id, empresa_id, COUNT(*) FROM configuraciones WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 GROUP BY cobro_id, empresa_id;
