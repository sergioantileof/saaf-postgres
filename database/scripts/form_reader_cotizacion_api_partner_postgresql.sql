-- JSON Cotización según la "Guía de Integración API Venta/Ingresar – Serviex v1.0" (postgresql).
-- Ajusta parámetros que YA existen en configuraciones (proceso 50, grupo form_reader_cotizacion).
-- Los parámetros nuevos (subgrupos planes, coberturas, personas, api, obligatorios y otros) se crean con:
--     php artisan form-reader:cotizacion-configurar
-- (sólo agrega lo que falta; no modifica valores existentes).

START TRANSACTION;

-- 1) Beneficiarios: la guía los pide en el JSON (antes se enviaba una lista vacía).
UPDATE configuraciones SET valor = 'true'
 WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50
   AND subgrupo = 'general' AND atributo = 'incluir_beneficiarios';

-- 2) Dirección: el campo "Calle, Block, Depto, Villa, etc." quedaba excluido por el patrón %depto%.
UPDATE configuraciones SET valor = REPLACE(valor, ',%depto%,', ',')
 WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50
   AND subgrupo = 'datos_excluir' AND atributo = 'calle' AND valor LIKE '%,\%depto\%,%';

-- 3) FotoTitular, FotoFrente y FotoDorso ya no forman parte del contrato.
DELETE FROM configuraciones
 WHERE grupo = 'form_reader_cotizacion' AND proceso_id = 50
   AND subgrupo = 'fijos' AND atributo IN ('FotoTitular', 'FotoFrente', 'FotoDorso');

COMMIT;
