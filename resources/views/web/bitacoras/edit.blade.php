<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Actualizar usuario
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">

                <div class="pt-4 pb-8 px-4">

                    <form method="POST" action="{{ route('clientes.update') }}">
                        @csrf
            
                        <input type="hidden" name="id" value="{{ $cliente->id }}" />
                        <input type="hidden" name="empresa_id" value="{{ $cliente->empresa_id }}" />

                        <div class="mb-3">
                            <x-input icon="home" right-icon="pencil" label="Nombres" name="nombres" value="{{ $cliente->nombres }}" required autofocus />
                        </div>
            
                        <div class="mb-3">
                            <x-input icon="home" right-icon="pencil" label="Apellidos" name="apellidos" value="{{ $cliente->apellidos }}" required />
                        </div>

                        <div class="mb-3">
                            <x-input icon="home" right-icon="pencil" label="Rut" name="rut" value="{{ $cliente->rut }}" required />
                        </div>

                        <div class="mb-3">
                            <x-input icon="home" right-icon="pencil" label="Dv" name="dv" value="{{ $cliente->dv }}" required />
                        </div>

                        <div class="mb-3">
                            <select name="tipo_persona" label="Tipo Persona" placeholder="Selecciona..." wire:model="tipo_persona">
                                <option value="natural" @if($cliente->tipo_persona == 'natural') selected @endif>Natural</option>
                                <option value="juridica" @if($cliente->tipo_persona == 'juridica') selected @endif>Jurídica</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-between mt-10 mb-5">
                            <button href="{{ route('clientes', $cliente->empresa_id) }}" secondary class="btn" icon="view-list" label=" Listado " />

                            <button type="submit" secondary class="btn" icon="save" label=" Actualizar " />
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>

</x-app-layout>