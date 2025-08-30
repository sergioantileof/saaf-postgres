<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Actualización de preferencias: <strong class="text-green-700" >{{ ucwords($titulo) }}<strong>
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">

                <div class="pt-4 pb-8 px-4">
                    {{-- @livewire('deuda-columna-nomina-table', ['cobro_id' => $id]) --}}

                    <form action="{{ route('columnanominas.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="cobro_id" value="{{ $cobro_id }}" />
                        <input type="hidden" name="empresa_id" value="{{ $empresa_id }}" />
                        <input type="hidden" name="url" value="{{ $url }}" />
                    
                        <div class="flex items-center justify-between mt-10 mb-5">
                            
                            <button icon="save" emerald label="Actualizar Preferencias" type="submit" />

                            <button icon="view-list" secondary label="Listado Empresas" href="{{ route('empresas') }}" />

                            <button icon="view-list" secondary label="Listado Cobros" href="{{ route('cobros', $empresa_id) }}" />

                        </div>

                        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" class="px-6 py-3">
                                            Col ID
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Índice
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Título
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Estado
                                        </th>
                                        <th scope="col" class="px-6 py-3">
                                            Nulo
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($columnaNominas as $columnaNomina)
                                        <tr class="bg-white border-b dark:bg-gray-900 dark:border-gray-700">
                                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                {{ $columnaNomina->id }}
                                                <x-input type="hidden" name="id[]" value="{{ $columnaNomina->id }}" />
                                            </th>
                                            <td class="px-6 py-4">
                                                <x-input right-icon="pencil" name="indice[]" value="{{ $columnaNomina->indice }}" />
                                            </td>
                                            <td class="px-6 py-4">
                                                <x-input right-icon="pencil" name="titulo[]" value="{{ $columnaNomina->titulo }}" />
                                            </td>
                                            <td class="px-6 py-4">
                                                <select name="estado_id[]">
                                                    <option value="1" @if($columnaNomina->estado_id == 1) selected @endif>Activo</option>
                                                    @if( $columnaNomina->nulo == 'si' )
                                                    <option value="2" @if($columnaNomina->estado_id == 2) selected @endif>Anulado</option>
                                                    @endif
                                                </select>
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ strtoupper($columnaNomina->nulo) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>