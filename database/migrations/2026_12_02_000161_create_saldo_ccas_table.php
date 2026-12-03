<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `saldo_ccas` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('saldo_ccas', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->date('fechacomp');
            $table->time('horacomp');
            $table->char('tipotx', 2);
            $table->date('fechagen');
            $table->time('horagen');
            $table->char('nsecuencia', 6);
            $table->char('tipomsg', 4);
            $table->bigInteger('codtrans');
            $table->bigInteger('monto');
            $table->timestamp('timestampcca');
            $table->string('ntrace', 15);
            $table->date('fechaifo');
            $table->time('horaifo');
            $table->string('codaut', 15);
            $table->char('codrsp', 3);
            $table->char('bcoori', 4);
            $table->string('ctaori', 25);
            $table->bigInteger('rutgirador');
            $table->char('dvgirador', 1);
            $table->string('nomgirador', 100);
            $table->char('bcodest', 4);
            $table->string('ctadest', 25);
            $table->bigInteger('rutdestina');
            $table->char('dvdestina', 1);
            $table->string('nomdestina', 100);
            $table->string('refer', 100);
            $table->string('indtefmasiva', 100);
            $table->string('noperacion', 100);
            $table->date('fecha');
            $table->date('periodo');
            $table->string('archivo', 50);
            $table->enum('clasificacion', ['cargo', 'abono']);
            $table->integer('estado_id')->default(1);
            $table->timestamps();
            $table->index(['ntrace'], 'saldo_ccas_indice_ntrace');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saldo_ccas');
    }
};
