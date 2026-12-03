<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla `contactos` (línea base generada desde la estructura de producción, MySQL 8.0).
 * Compatible con MySQL y PostgreSQL: lo exclusivo de MySQL (motor, charset, collation,
 * ON UPDATE, MODIFY) se aplica sólo cuando la conexión es MySQL.
 * Las llaves foráneas se crean en 2026_12_02_000900_add_foreign_keys.php.
 */
return new class extends Migration
{
    public function up(): void
    {
        $mysql = DB::getDriverName() === 'mysql';

        Schema::create('contactos', function (Blueprint $table) use ($mysql) {
            if ($mysql) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';
            }

            $table->id();
            $table->string('codigo', 25)->comment('código específico para diferenciar el envío, por ejemplo póliza o contrato');
            $table->string('nombre', 70)->nullable()->comment('corresponde al número de celular, teléfono o email');
            $table->string('valor', 70)->comment('corresponde al número de celular, teléfono o email');
            $table->enum('destino', ['para', 'copia'])->nullable()->comment('para uso si es email');
            $table->enum('tipo', ['celular', 'teléfono', 'email', 'dirección']);
            $table->string('comuna', 80)->nullable();
            $table->string('ciudad', 80)->nullable();
            $table->string('validacion', 30)->nullable();
            $table->timestamp('validacion_fecha')->nullable();
            $table->text('observacion')->nullable();
            $table->enum('nuevo', ['0', '1'])->nullable()->default('0');
            $table->enum('informado', ['0', '1'])->nullable()->default('0');
            $table->integer('estado_id')->default(1)->comment('1=activo ; 2=anulado');
            $table->bigInteger('cliente_id', false, true)->comment('puede ser persona natural o jurídica');
            $table->bigInteger('cobro_id', false, true)->comment('asociar a un proceso de nómina');
            $table->bigInteger('empresa_id', false, true)->comment('asociar a un proceso de nómina');
            $table->timestamps();
            $table->index(['cliente_id'], 'contactos_cliente_id_foreign');
            $table->index(['cobro_id'], 'contactos_cobro_id_foreign');
            $table->index(['empresa_id'], 'contactos_empresa_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contactos');
    }
};
