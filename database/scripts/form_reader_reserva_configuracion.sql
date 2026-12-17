-- =====================================================================================
-- Reserva de edición de formularios: minutos sin cambios antes de liberar el formulario.
-- SQL estándar: sirve igual para MySQL 8 y PostgreSQL. Se puede ejecutar varias veces
-- (sólo inserta lo que falta). Sin esta fila se usan 5 minutos.
--
-- Una fila por empresa con nóminas activas en el proceso OCR (50). Valor permitido: 1 a 120.
-- =====================================================================================

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_reserva', 'edicion', 'number', 'Minutos sin cambios para liberar', 'minutos_inactividad', '5', NULL, 50, NULL, NULL, e.empresa_id
FROM (SELECT DISTINCT empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) e
WHERE NOT EXISTS (
    SELECT 1 FROM configuraciones c
    WHERE c.grupo = 'form_reader_reserva'
      AND c.atributo = 'minutos_inactividad'
      AND c.empresa_id = e.empresa_id
);

-- Para cambiar el plazo (ej. 10 minutos):
-- UPDATE configuraciones SET valor = '10' WHERE grupo = 'form_reader_reserva' AND atributo = 'minutos_inactividad' AND empresa_id = 1;
