/**
 * Select2 para selects de componentes Livewire (búsqueda dentro de las opciones).
 *
 * Uso en la vista:
 *   <div wire:ignore>
 *     <select class="form-select" data-buscador data-model="userId"
 *             [data-disabled-model="disabled"] [data-allow-clear="false"]
 *             [data-placeholder="Elegir..."]> ... </select>
 *   </div>
 *
 * - data-model: propiedad Livewire que se actualiza al elegir (diferida, igual que wire:model).
 *   En un select multiple la propiedad recibe un arreglo (vacío si no hay nada elegido).
 * - data-disabled-model: propiedad que vale 'disabled' cuando el select debe quedar deshabilitado.
 * - El contenedor con wire:ignore evita que Livewire borre el HTML que genera Select2; los
 *   valores que cambie el servidor (editar, limpiar filtros, reset) se copian al select después
 *   de cada respuesta de Livewire.
 * El marcador es data-buscador y no data-select2: Select2 lee el atributo data-select2 como su
 * propia instancia y falla al iniciar.
 * Requiere jQuery y assets/js/select2.min.js cargados antes.
 */
(function () {
    'use strict';

    var idioma = {
        noResults: function () { return 'Sin resultados'; },
        searching: function () { return 'Buscando…'; },
    };

    function disponible() {
        return !!(window.jQuery && window.jQuery.fn && window.jQuery.fn.select2 && window.Livewire);
    }

    /** $wire del componente Livewire que contiene el elemento. */
    function componente(el) {
        var raiz = el.closest('[wire\\:id]');
        return raiz ? window.Livewire.find(raiz.getAttribute('wire:id')) : null;
    }

    /** Valor del select para Livewire: arreglo en los multiple, null si está vacío. */
    function valorSelect(el) {
        var valor = window.jQuery(el).val();
        if (el.multiple) {
            return Array.isArray(valor) ? valor : [];
        }
        return (valor === '' || valor === undefined) ? null : valor;
    }

    /** Valor de Livewire normalizado para comparar y asignar al select. */
    function valorServidor(el, valor) {
        if (el.multiple) {
            if (valor === null || valor === undefined || valor === '') {
                return [];
            }
            return (Array.isArray(valor) ? valor : Object.values(valor)).map(String);
        }
        return (valor === null || valor === undefined) ? '' : String(valor);
    }

    function iniciar(el) {
        var $el = window.jQuery(el);
        if ($el.data('select2')) {
            return;
        }

        try {
            var modal = el.closest('.modal');
            $el.select2({
                width: '100%',
                placeholder: el.dataset.placeholder || 'Elegir...',
                allowClear: el.dataset.allowClear !== 'false',
                // Dentro de un modal de Bootstrap el buscador sólo recibe el foco si la lista se abre en el modal.
                dropdownParent: modal ? window.jQuery(modal) : window.jQuery(document.body),
                language: idioma,
            });

            // Elegir (o limpiar) actualiza la propiedad Livewire, sin pedir una respuesta al servidor.
            $el.on('change', function () {
                var wire = componente(el);
                if (wire && el.dataset.model) {
                    wire.set(el.dataset.model, valorSelect(el), false);
                }
            });
        } catch (e) {
            console.error('[select2] No se pudo iniciar el select', el, e);
        }
    }

    /** Inicia los selects pendientes y copia en ellos los valores actuales del servidor. */
    function sincronizar(raiz) {
        if (!disponible() || !raiz) {
            return;
        }

        raiz.querySelectorAll('select[data-buscador]').forEach(function (el) {
            iniciar(el);

            var wire = componente(el);
            if (!wire) {
                return;
            }

            try {
                var $el = window.jQuery(el);

                if (el.dataset.model) {
                    var valor = valorServidor(el, wire.get(el.dataset.model));
                    var actual = el.multiple ? valorSelect(el).map(String) : String($el.val() == null ? '' : $el.val());
                    if (JSON.stringify(actual) !== JSON.stringify(valor)) {
                        $el.val(valor).trigger('change.select2'); // sólo redibuja Select2, no vuelve a avisar a Livewire
                    }
                }

                if (el.dataset.disabledModel) {
                    var deshabilitado = wire.get(el.dataset.disabledModel) === 'disabled';
                    if (el.disabled !== deshabilitado) {
                        $el.prop('disabled', deshabilitado);
                    }
                }
            } catch (e) {
                console.error('[select2] No se pudo sincronizar el select', el, e);
            }
        });
    }

    function registrar() {
        if (!window.Livewire || registrar.hecho) {
            return;
        }
        registrar.hecho = true;

        // Después de cada respuesta de Livewire (abrir el modal de edición, limpiar filtros, reset, etc.).
        window.Livewire.hook('commit', function (datos) {
            datos.succeed(function () {
                queueMicrotask(function () { sincronizar(datos.component.el); });
            });
        });

        sincronizar(document);
    }

    if (window.Livewire) {
        registrar();
    }
    // Los componentes recién quedan disponibles en Livewire.find() al inicializarse.
    document.addEventListener('livewire:initialized', function () {
        registrar();
        sincronizar(document);
    });
    document.addEventListener('livewire:navigated', function () { sincronizar(document); });
})();
