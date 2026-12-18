-- =====================================================================================
-- Reserva de edición de formularios: parámetros en la tabla configuraciones.
-- SQL estándar: sirve igual para MySQL 8 y PostgreSQL. Se puede ejecutar varias veces
-- (sólo inserta lo que falta). Una fila por empresa con nóminas activas en el proceso OCR (50).
--
--   minutos_inactividad  Minutos sin cambios antes de liberar el formulario (1 a 120). Defecto 5.
--   proceso_editores     proceso_id de la tabla proceso_users que habilita a un usuario para
--                        tomar y editar formularios (estado_id = 1). Defecto 50.
-- =====================================================================================

INSERT INTO configuraciones (grupo, subgrupo, tipo_dato, titulo, atributo, valor, valor_posible, proceso_id, cobro_id, nomina_id, empresa_id)
SELECT 'form_reader_reserva', 'edicion', 'number', p.titulo, p.atributo, p.valor, NULL, 50, NULL, NULL, e.empresa_id
FROM (SELECT DISTINCT empresa_id FROM proceso_seleccionados WHERE proceso_id = 50 AND estado_id = 1) e
CROSS JOIN (
              SELECT 'Minutos sin cambios para liberar' AS titulo, 'minutos_inactividad' AS atributo, '5' AS valor
    UNION ALL SELECT 'Proceso de usuarios editores',              'proceso_editores',                 '50'
) p
WHERE NOT EXISTS (
    SELECT 1 FROM configuraciones c
    WHERE c.grupo = 'form_reader_reserva'
      AND c.atributo = p.atributo
      AND c.empresa_id = e.empresa_id
);

-- Habilitar a un usuario para editar formularios (también se puede hacer desde el menú
-- "Usuarios Procesos"). Reemplace user_id y empresa_id:
-- INSERT INTO proceso_users (proceso_id, user_id, estado_id, empresa_id, created_at, updated_at)
-- VALUES (50, 123, 1, 1, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);
