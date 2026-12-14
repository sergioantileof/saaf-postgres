-- Ajustes por la validación del cliente de 20 JSON (Validacion_Consolidado_JSON_Serviex_V1) (postgresql).
-- Modifica parámetros que YA existen en configuraciones (proceso 50, grupo form_reader_cotizacion).
-- Los parámetros nuevos (por_defecto.agente_codigo, tipo_via_id, ocupacion_id, parentesco_id,
-- comuna_id y dss.fonasa_id) se crean después con: php artisan form-reader:cotizacion-configurar
-- Se puede ejecutar más de una vez.

START TRANSACTION;

-- 1) Apellidos: paterno = penúltima palabra del nombre completo, materno = última.
UPDATE configuraciones SET valor = 'penultima'
 WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'general' AND atributo = 'paterno_posicion';

-- 2) Plan 106: TipoPlanID 648 (no puede ir en 0).
UPDATE configuraciones SET valor = REPLACE(valor, 'TipoPlanID=0,', 'TipoPlanID=648,')
 WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'planes' AND atributo = '106';

-- 3) IMC: 1 = estatura en centímetros ("Cm"), 2 = peso en kilos ("Kg").
UPDATE configuraciones SET valor = '1'  WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'dss' AND atributo = 'estatura_id';
UPDATE configuraciones SET valor = 'Cm' WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'dss' AND atributo = 'estatura_alternativa';
UPDATE configuraciones SET valor = '2'  WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'dss' AND atributo = 'peso_id';
UPDATE configuraciones SET valor = 'Kg' WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'dss' AND atributo = 'peso_alternativa';

-- 4) Fecha de nacimiento de beneficiarios y dependientes: reconocer la columna "Fecha de Nac".
UPDATE configuraciones SET valor = CONCAT(valor, ',%fecha%nac%')
 WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'columnas_grupo' AND atributo = 'fecha_nacimiento'
   AND valor NOT LIKE '%\%fecha\%nac\%,%' AND valor NOT LIKE '%\%fecha\%nac\%';

-- 5) TipoPlanID obligatorio.
UPDATE configuraciones SET valor = CONCAT(valor, ',Cotizacion.TipoPlanID')
 WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'obligatorios' AND atributo = 'cotizacion'
   AND valor NOT LIKE '%Cotizacion.TipoPlanID%';

-- 6) Con errores bloqueantes no se envía a la API Emisión Póliza.
UPDATE configuraciones SET valor = 'false'
 WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50 AND subgrupo = 'api' AND atributo = 'enviar_con_errores';

COMMIT;
