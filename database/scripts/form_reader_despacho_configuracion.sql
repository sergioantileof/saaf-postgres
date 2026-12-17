-- =====================================================================================
-- Despacho de documentos: parámetros del PDF en la tabla configuraciones.
-- SQL estándar: sirve igual para MySQL 8 y PostgreSQL. Se puede ejecutar varias veces
-- (sólo inserta lo que falta).
--
-- Crea una fila por parámetro para cada empresa con nóminas activas en el proceso OCR (50),
-- con cobro_id vacío (vale para todas sus nóminas). Para un valor distinto en una nómina,
-- duplique la fila con el cobro_id de esa nómina: esa fila tiene prioridad.
--
--   titulo          Título del PDF.
--   logo_cliente    Archivo dentro de public/assets/images/brand-logos (ej. logo_cliente.png).
--                   Vacío: se usa el logo del comprobante de la nómina (cobro_comprobantes.logo).
--   logo_proveedor  Archivo dentro de public/assets/images/brand-logos.
--   digitos_codigo  Largo del número del código de barras (8 a 18; con largo par queda más compacto).
-- =====================================================================================

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_despacho', 'pdf', p.tipo_dato, p.titulo, p.atributo, p.valor, NULL, 50, NULL, NULL, e.empresa_id
FROM (SELECT DISTINCT empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) e
CROSS JOIN (
          SELECT 'text'   AS tipo_dato, 'Título del PDF de despacho'     AS titulo, 'titulo'         AS atributo, 'Despacho de Documentos' AS valor
    UNION ALL SELECT 'text',   'Logo del cliente (brand-logos)',        'logo_cliente',   NULL
    UNION ALL SELECT 'text',   'Logo empresa proveedora (brand-logos)', 'logo_proveedor', 'logo-k-leu1-1.png'
    UNION ALL SELECT 'number', 'Dígitos del código de barras',          'digitos_codigo', '12'
) p
WHERE NOT EXISTS (
    SELECT 1 FROM configuraciones c
    WHERE c.grupo = 'form_reader_despacho'
      AND c.atributo = p.atributo
      AND c.empresa_id = e.empresa_id
      AND c.cobro_id IS NULL
);

-- Logo del cliente (reemplace el nombre del archivo y el empresa_id):
-- UPDATE configuraciones SET valor = 'logo_cliente.png'
--  WHERE grupo = 'form_reader_despacho' AND atributo = 'logo_cliente' AND empresa_id = 1 AND cobro_id IS NULL;
