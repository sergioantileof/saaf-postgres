<div>
    <x-button wire:click="$set('open', true)" secondary class="btn" icon="plus" label="Nuevo Cliente" />

    <x-modal blur wire:model="open">
        <x-card title="Crear nuevo usuario">
                    <x-input type="hidden" name="empresa_ide" value="{{ $empresa_id }}" />
                    <div class="mb-3">
                        <x-input icon="user" right-icon="pencil" label="Nombres" name="nombres" wire:model="nombres" required autofocus />
                    </div>
        
                    <div class="mb-3">
                        <x-input icon="user" right-icon="pencil" label="Apellidos" name="apellidos" wire:model="apellidos" required />
                    </div>

                    <div class="mb-3">
                        <x-input icon="at-symbol" right-icon="pencil" label="Rut" wire:model="rut" name="rut" required />
                    </div>

                    <div class="mb-3">
                            <x-input icon="phone" right-icon="pencil" label="Dv" wire:model="dv" name="dv" required />
                    </div>

                    <div class="mb-3">
                        <x-select
                                name="tipo_persona"
                                label="Tipo Persona"
                                placeholder="Selecciona..."
                                :options="[
                                    ['name' => 'Natural',  'id' => 'natural'],
                                    ['name' => 'Juridica',  'id' => 'juridica']
                                    ]"
                                option-label="name"
                                option-value="id"
                                wire:model.defer="tipo_persona"
                            />
                    </div>

            <x-slot name="footer">
                <div class="flex justify-between gap-x-4">
                    <x-button icon="x" class="py-2 px-3" gray label="Cerrar" x-on:click="close" />
                    <x-button icon="save" class="py-2 px-3 disabled:opacity(0.25)" primary label="Guardar" wire:click="createCliente" wire:loading.attr="disabled" wire:target="createCliente" />
                </div>
            </x-slot>
        </x-card>
    </x-modal>
</div>
