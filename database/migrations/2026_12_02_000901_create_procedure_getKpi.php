<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Procedimiento `getKpi`: porcentaje de créditos del mes con estado 7 u 11.
 * MySQL: procedimiento almacenado (igual a producción, sin DEFINER).
 * PostgreSQL: función equivalente; se consulta con SELECT * FROM getkpi('2026-11-01').
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP PROCEDURE IF EXISTS `getKpi`');
            DB::unprepared(<<<'SQL'
CREATE PROCEDURE `getKpi`(periodo DATE)
BEGIN 

DECLARE cantFinal BIGINT;
DECLARE cantTotal BIGINT;

SELECT COUNT(creditos.id) INTO cantFinal FROM creditos WHERE DATE_FORMAT(creditos.fecha, '%Y-%m') = DATE_FORMAT(periodo, '%Y-%m') AND creditos.estado_id IN(7, 11);
SELECT COUNT(creditos.id) INTO cantTotal FROM creditos WHERE DATE_FORMAT(creditos.fecha, '%Y-%m') = DATE_FORMAT(periodo, '%Y-%m');

SELECT (ROUND((cantFinal/cantTotal)*100, 2)) AS porcentaje;

END
SQL);

            return;
        }

        DB::unprepared(<<<'SQL'
CREATE OR REPLACE FUNCTION getkpi(periodo date) RETURNS TABLE (porcentaje numeric)
LANGUAGE plpgsql AS $fn$
DECLARE
    cant_final bigint;
    cant_total bigint;
    inicio date := date_trunc('month', periodo)::date;
BEGIN
    SELECT COUNT(c.id) INTO cant_final FROM creditos c
     WHERE c.fecha >= inicio AND c.fecha < inicio + INTERVAL '1 month' AND c.estado_id IN (7, 11);
    SELECT COUNT(c.id) INTO cant_total FROM creditos c
     WHERE c.fecha >= inicio AND c.fecha < inicio + INTERVAL '1 month';
    RETURN QUERY SELECT ROUND((cant_final::numeric / NULLIF(cant_total, 0)) * 100, 2);
END;
$fn$
SQL);
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP PROCEDURE IF EXISTS `getKpi`');
        } else {
            DB::unprepared('DROP FUNCTION IF EXISTS getkpi(date)');
        }
    }
};
