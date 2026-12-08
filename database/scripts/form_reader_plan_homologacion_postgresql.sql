-- Homologación del nombre del plan escrito en el formulario con el catálogo "plan" (postgresql).
-- auxiliares.valor_2 = "Nombre en formulario" (varios nombres separados por "|").
-- Con esto se obtiene Cotizacion.Plan.ID (y TipoFlujoID / TipoPlanID del plan).
-- Si usa FORM_READER_AUX_PREFIJO, anteponga el prefijo al título 'plan'.
-- Si FORM_READER_AUX_EMPRESA_ID está definido, agregue "AND empresa_id = <id>" a cada UPDATE.

START TRANSACTION;

UPDATE auxiliares SET valor_2 = 'PLAN MUJER A'                              WHERE titulo = 'plan' AND valor_1 = '1';
UPDATE auxiliares SET valor_2 = 'PLAN TOP'                                  WHERE titulo = 'plan' AND valor_1 = '2';
UPDATE auxiliares SET valor_2 = 'PLAN DOS'                                  WHERE titulo = 'plan' AND valor_1 = '106';
UPDATE auxiliares SET valor_2 = 'PF A MEDIDA'                               WHERE titulo = 'plan' AND valor_1 = '241';
UPDATE auxiliares SET valor_2 = 'ONCOLOGICO FAMILIAR|ONCOLOGICOI FAMILIAR'  WHERE titulo = 'plan' AND valor_1 = '252';

COMMIT;

-- Verificación:
-- SELECT key, valor_1, valor_2 FROM auxiliares WHERE titulo = 'plan' ORDER BY CAST(valor_1 AS INTEGER);
