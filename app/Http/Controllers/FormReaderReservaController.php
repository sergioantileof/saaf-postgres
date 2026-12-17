<?php

namespace App\Http\Controllers;

use App\Models\FormDocument;
use App\Services\FormReader\Revisiones\ReservaFormulario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Libera la reserva de edición cuando el usuario sale de la página del formulario.
 * Lo llama el navegador con navigator.sendBeacon (al cerrar la pestaña, recargar o navegar).
 */
class FormReaderReservaController extends Controller
{
    public function liberar(Request $request, FormDocument $document, ReservaFormulario $reservas): Response
    {
        try {
            $token = (string) $request->input('token', '');

            // Sin token no se libera: evita soltar una reserva que la página recargada ya renovó.
            if ($request->user() && preg_match('/^[0-9a-f-]{36}$/i', $token)) {
                $reservas->liberar($document->id, (int) $request->user()->id, $token);
            }
        } catch (Throwable $e) {
            Log::warning('[FormReader] Reserva: error al liberar al salir. '.$e->getMessage(), ['document' => $document->id]);
        }

        // sendBeacon no lee la respuesta.
        return response()->noContent();
    }
}
