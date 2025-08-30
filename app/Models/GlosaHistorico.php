<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class GlosaHistorico extends Model
{
    use HasFactory;

    protected $fillable = [
        'glosa',
        'accion', //ENUM('procesa','deriva') NOT NULL COLLATE 'utf8mb4_unicode_ci',
        'rut', //BIGINT(20) NULL DEFAULT NULL,
        'dv', //VARCHAR(1) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
        'poliza', //VARCHAR(30) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
        'contrato', //VARCHAR(30) NULL DEFAULT NULL COLLATE 'utf8mb4_unicode_ci',
        'agrupa', //TINYINT(1) NOT NULL DEFAULT '0',
        'cobro_ids', //VARCHAR(25) NOT NULL COMMENT 'ids la tabla Cobro para definir en qué nómina(s) se realiza el cruce, forma json [1,2,3]' COLLATE 'utf8mb4_unicode_ci',
        'cobro_agrupa', //VARCHAR(100) NULL DEFAULT NULL COMMENT '[1 => [campo_1, campo_2], 2 => [campo_1]' COLLATE 'utf8mb4_unicode_ci',
        'deriva', //TINYINT(1) NOT NULL DEFAULT '0',
        'deriva_user_id', //BIGINT(20) UNSIGNED NULL DEFAULT NULL,
        'cartola_id', //BIGINT(20) UNSIGNED NOT NULL,
        'user_id', //BIGINT(20) UNSIGNED NOT NULL,
        'empresa_id', //BIGINT(20) UNSIGNED NOT NULL,
        'created_at', //TIMESTAMP NULL DEFAULT NULL,
        'updated_at', //TIMESTAMP NULL DEFAULT NULL,
    ];

    public static function createGlosaHistorico(array $matriz)
    {
        $user = Auth::user();

        $glosa = $matriz['glosa'];
        $procesar = ( !isset($matriz['accion']) ) ? 'procesar' : $matriz['accion'];
        $rut = ( !isset($matriz['rut']) ) ? NULL : $matriz['rut'];
        $dv = ( !isset($matriz['dv']) ) ? NULL : $matriz['dv'];
        $poliza = ( !isset($matriz['poliza']) ) ? NULL : $matriz['poliza'];
        $contrato = ( !isset($matriz['contrato']) ) ? NULL : $matriz['contrato'];
        $agrupa = ( !isset($matriz['agrupa']) ) ? NULL : $matriz['agrupa'];
        $cobro_ids = ( !isset($matriz['cobro_ids']) ) ? NULL : $matriz['cobro_ids'];
        $cobro_agrupa = ( !isset($matriz['cobro_agrupa']) ) ? NULL : $matriz['cobro_agrupa'];
        $deriva = ( !isset($matriz['deriva']) ) ? NULL : $matriz['deriva'];
        $deriva_user_id = ( !isset($matriz['deriva_user_id']) ) ? NULL : $matriz['deriva_user_id'];
        $cartola_id = ( !isset($matriz['cartola_id']) ) ? NULL : $matriz['cartola_id'];
        $user_id = ( !isset($matriz['user_id']) ) ? $user->id : $matriz['user_id'];
        $empresa_id = ( !isset($matriz['empresa_id']) ) ? $user->empresa_id : $matriz['empresa_id'];

        $glosa1 = GlosaHistorico::create([
            'glosa' => $glosa,
            'accion' => $procesar,
            'rut' => $rut, 
            'dv' => $dv,  
            'poliza' => $poliza, 
            'contrato' => $contrato, 
            'agrupa' => $agrupa, 
            'cobro_ids' => $cobro_ids, 
            'cobro_agrupa' => $cobro_agrupa, 
            'deriva' => $deriva, 
            'deriva_user_id' => $deriva_user_id, 
            'cartola_id' => $cartola_id, 
            'user_id' => $user_id, 
            'empresa_id' => $empresa_id, 
            'created_at' => now(), 
            'updated_at' => now(), 
        ]);

        return $glosa1->id;

    }


    public static function updateGlosaHistorico(array $matriz)
    {
        $user = Auth::user();

        $id = $matriz['id'];
        $procesar = ( !isset($matriz['accion']) ) ? 'procesar' : $matriz['accion'];
        $rut = ( !isset($matriz['rut']) ) ? NULL : $matriz['rut'];
        $dv = ( !isset($matriz['dv']) ) ? NULL : $matriz['dv'];
        $poliza = ( !isset($matriz['poliza']) ) ? NULL : $matriz['poliza'];
        $contrato = ( !isset($matriz['contrato']) ) ? NULL : $matriz['contrato'];
        $agrupa = ( !isset($matriz['agrupa']) ) ? NULL : $matriz['agrupa'];
        $cobro_ids = ( !isset($matriz['cobro_ids']) ) ? NULL : $matriz['cobro_ids'];
        $cobro_agrupa = ( !isset($matriz['cobro_agrupa']) ) ? NULL : $matriz['cobro_agrupa'];
        $deriva = ( !isset($matriz['deriva']) ) ? NULL : $matriz['deriva'];
        $deriva_user_id = ( !isset($matriz['deriva_user_id']) ) ? NULL : $matriz['deriva_user_id'];
        $cartola_id = ( !isset($matriz['cartola_id']) ) ? NULL : $matriz['cartola_id'];
        $user_id = ( !isset($matriz['user_id']) ) ? $user->id : $matriz['user_id'];
        $empresa_id = ( !isset($matriz['empresa_id']) ) ? $user->empresa_id : $matriz['empresa_id'];

        GlosaHistorico::where("id", $id)->update([
            'accion' => $procesar,
            'rut' => $rut, 
            'dv' => $dv,  
            'poliza' => $poliza, 
            'contrato' => $contrato, 
            'agrupa' => $agrupa, 
            'cobro_ids' => $cobro_ids, 
            'cobro_agrupa' => $cobro_agrupa, 
            'deriva' => $deriva, 
            'deriva_user_id' => $deriva_user_id, 
            'updated_at' => now(), 
        ]);

        return $id;

    }
}
