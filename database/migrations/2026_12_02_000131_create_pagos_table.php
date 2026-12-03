<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `pagos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('pagos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('persona', 25)->nullable()->comment('jurídico ; natural');
            $table->bigInteger('medio_pago', false, true)->comment('1 = webpay ; 2 = transferencia; 3 = one click');
            $table->double('total');
            $table->bigInteger('rut', false, true);
            $table->string('contrato', 30)->comment('póliza, contrato, número socio');
            $table->bigInteger('documento')->nullable()->comment('factura, boleta, nota de cobro, comprobante, etc');
            $table->date('periodo')->nullable();
            $table->string('token', 250)->nullable()->comment('token de algún medio de pago');
            $table->string('tarjeta', 20)->nullable()->comment('últimos 4 dígitos');
            $table->string('tipo_tarjeta', 20)->nullable()->comment('visa, master, etc');
            $table->bigInteger('user_id', false, true);
            $table->bigInteger('empresa_id', false, true);
            $table->bigInteger('cobro_id', false, true);
            $table->bigInteger('estado_id', false, true)->default(1);
            $table->timestamps();
            $table->index(['user_id'], 'pagos_user_id_foreign');
            $table->index(['empresa_id'], 'pagos_empresa_id_foreign');
            $table->index(['cobro_id'], 'pagos_cobro_id_foreign');
            $table->index(['estado_id'], 'pagos_estado_id_foreign');
        });

        // Definiciones que Blueprint no expresa exactamente.
        if ($mysql) {
            // MySQL: se aplican tal como están en producción.
            DB::statement('ALTER TABLE `pagos` MODIFY `total` double(20,0) NOT NULL');
        }
        // PostgreSQL: double precision no admite (M,D) ni unsigned; la columna queda como double precision.
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
