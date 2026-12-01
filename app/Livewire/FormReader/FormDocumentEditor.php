<?php

namespace App\Livewire\FormReader;

/**
 * Modo "dos pantallas", ventana 1: sólo el formulario con los campos editables.
 *
 * Hereda toda la lógica del detalle (guardar, agregar/eliminar campos, marcar revisado,
 * releer), así que ambas vistas se comportan igual. Las imágenes se ven en la otra
 * ventana (FormDocumentViewer), que se sincroniza por BroadcastChannel: al enfocar un
 * campo, el visor salta a la página de ese campo.
 */
class FormDocumentEditor extends FormDocumentShow
{
    public function render()
    {
        return $this->renderVista('livewire.form-reader.form-document-editor', 'Formulario');
    }
}
