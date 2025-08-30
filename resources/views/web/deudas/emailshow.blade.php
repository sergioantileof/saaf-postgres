<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Configuraciones
    </h2>
</x-slot>

<div class="py-4">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="py-4 px-4 border m-2 border-gray-200 rounded">
                <x-jet.msj-sesion />
                <p>
                    Crea la configuración de los los procesos de entrada, salida y respuesta del procesamiento de la nómina
                </p>
            </div>
            <div class="pt-5 pb-5 px-4">
                <div class="grid grid-rows-1 gap-2 my-5 border border-gray-200 rounded">
                    <button class="w-64 m-5" icon="view-list" secondary label="Listado Cobros" href="{{ route('cobros', $empresa_id) }}" />
                </div>
                <div class="grid grid-rows-1 gap-2 my-5 border border-gray-200 rounded">
                    <div class="text-center my-3">
                        <p>
                            <strong>
                                Totales
                            </strong>
                        </p>
                        <div class="row">
                            <div>Total Asegurados: <strong>{{ $deudas }}</strong></div>
                            <div>Total Empresas: <strong>{{ $clientes }}</strong></div>
                            <div>Total Contactos:  <strong>{{ $contactos }}</strong></div>
                        </div>
                    </div>
                </div>
                <div class="grid grid-rows-1 gap-2 my-5 border border-gray-200 rounded">
                        
                    <form method="POST" action="{{ route('deudas.archivo.generar') }}">
                        @csrf
                        <input type="hidden" name="cobro_id" value="{{ $cobro_id }}" />
                        <input type="date" name="periodo" value="" required />
                        <button type="submit" secondary class="btn" icon="save" label=" Generar Archivos " />
                    </form>
                    <br>
                    <form method="POST" action="{{ route('deudas.email.procesar') }}">
                        @csrf
                        <input type="hidden" name="cobro_id" value="{{ $cobro_id }}" />
                        <input type="date" name="periodo" value="" required />
                        <button type="submit" secondary class="btn" icon="save" label=" Enviar Emails " />
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</x-app-layout>