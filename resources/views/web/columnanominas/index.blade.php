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
                
                <div class="pt-20 pb-20 px-4">
                    
                    <div class="flex items-center justify-between my-5 border border-gray-200 rounded">
                        <button class="w-64 m-5" icon="view-list" secondary label="Listado Cobros" href="{{ route('cobros', $empresa_id) }}" />
                    </div>

                    <div class="flex items-center justify-between my-5 border border-gray-200 rounded">
                        <button class="w-64 m-5" icon="cog" emerald label="Crear y Actualizar Entrada" href="{{ route('columnanominas.create', ['entrada', $cobro_id]) }}" />
                    </div>

                    <div class="flex items-center justify-between my-5 border border-gray-200 rounded">
                        <button class="w-64 m-5" icon="cog" emerald label="Crear Salida" href="{{ route('columnanominas.create', ['salida', $cobro_id]) }}" />
                    </div>

                    <div class="flex items-center justify-between my-5 border border-gray-200 rounded">
                        <button class="w-64 m-5" icon="cog" emerald label="Crear Respuesta" href="{{ route('columnanominas.create', ['respuesta', $cobro_id]) }}" />
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>