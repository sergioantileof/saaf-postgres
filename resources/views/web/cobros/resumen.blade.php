<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Cobros
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-8xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">

                <div class="grid grid-cols-2 gap-2 py-4 px-4 border m-2 border-gray-200 rounded">

                    <div>
                        <button href="{{ route('cobros', $cobro->empresa_id) }}" secondary class="btn" icon="view-list" label=" Listado " />
                    </div>

                    <x-jet.msj-sesion />

                </div>
                
                <div class="pt-4 pb-8 px-4">
                    

                    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    @for($i = 0 ; $i < count($campoTitulos) ; $i++)

                                    <th scope="col" class="px-6 py-3">
                                        {{ $campoTitulos[$i] }}
                                    </th>
                                    @endfor
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($deudas as $deuda)
                                    <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                        @php
                                        $campo = $campoNombres[0];
                                        @endphp
                                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                            {{ $deuda->$campo }}
                                        </th>
                                        @for($i = 1 ; $i < count($campoNombres) ; $i++)
                                        <td class="px-6 py-4">
                                            @php
                                                $campo = $campoNombres[$i];
                                            @endphp
                                            {{ $deuda->$campo }}
                                        </td>
                                        @endfor
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>







                </div>

            </div>
        </div>
    </div>
</x-app-layout>