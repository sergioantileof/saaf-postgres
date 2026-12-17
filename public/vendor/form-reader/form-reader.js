/*
 * Lector de formularios: componentes Alpine.
 *
 * Compatible con la versión CSP de Alpine (Livewire con csp_safe): en el HTML sólo se
 * usan nombres de propiedades, getters y métodos (x-on:click="anterior", x-text="etiqueta").
 * Toda la lógica vive aquí, en JavaScript normal, registrada con Alpine.data().
 * Los datos iniciales llegan por atributos data-* (data-paginas, data-extensiones...).
 * Los estilos (zoom, rotación, barra de progreso) se aplican con element.style (CSSOM),
 * que la CSP permite, en lugar de atributos style / :style.
 *
 * Debe cargarse ANTES que los scripts de Livewire (en el <head> del layout):
 *   <script src="{{ asset('vendor/form-reader/form-reader.js') }}" nonce="{{ Vite::cspNonce() }}"></script>
 */
(function () {
    'use strict';

    var registrado = false;

    /** Abre (o reutiliza) la ventana del visor ocupando la pantalla disponible. */
    function abrirVentanaVisor(url, nombre) {
        var ancho = (window.screen && window.screen.availWidth) || 1280;
        var alto = (window.screen && window.screen.availHeight) || 800;
        var opciones = 'popup=yes,left=0,top=0,width=' + ancho + ',height=' + alto;
        var ventana = window.open(url, nombre || 'fr-visor', opciones);
        if (ventana) { try { ventana.focus(); } catch (e) { /* sin acción */ } }
        return ventana;
    }

    /** Canal de comunicación entre las dos ventanas del mismo documento (mismo origen, sin servidor). */
    function abrirCanal(nombre) {
        if (!nombre || typeof window.BroadcastChannel !== 'function') { return null; }
        try { return new window.BroadcastChannel(nombre); } catch (e) { return null; }
    }

    /* ================================================================
     * Gráficos (ApexCharts) del panel de control
     * ================================================================ */

    /**
     * Devuelve el constructor de ApexCharts esté donde esté:
     *  - <script src="apexcharts.min.js"> tradicional (build UMD): crea window.ApexCharts;
     *  - Vite / npm con window.ApexCharts = ApexCharts;
     *  - builds que lo exponen como objeto con .default.
     */
    function obtenerApex() {
        var A = window.ApexCharts || (typeof globalThis !== 'undefined' ? globalThis.ApexCharts : undefined);
        if (A && typeof A !== 'function' && typeof A.default === 'function') { A = A.default; }
        return typeof A === 'function' ? A : null;
    }

    var FORMATOS = {
        entero: function (v) { return v === null || v === undefined ? '—' : Math.round(v).toLocaleString('es-CL'); },
        decimal: function (v) { return v === null || v === undefined ? '—' : Number(v).toLocaleString('es-CL', { maximumFractionDigits: 1 }); },
        porcentaje: function (v) { return v === null || v === undefined ? '—' : Number(v).toLocaleString('es-CL', { maximumFractionDigits: 1 }) + '%'; },
    };

    /**
     * Convierte la especificación compacta que envía PHP en opciones de ApexCharts.
     * Aquí viven los estilos comunes: marcas delgadas, barras con extremos redondeados,
     * grilla tenue, una sola escala Y, leyenda cuando hay 2+ series y tooltip al pasar el mouse.
     */
    function opcionesApex(spec, nonce) {
        var tipo = spec.tipo || 'bar';
        var esDona = tipo === 'donut';
        var formato = FORMATOS[spec.formato] || FORMATOS.entero;
        var variasSeries = esDona || (spec.series && spec.series.length > 1);

        var o = {
            chart: {
                type: tipo,
                height: spec.alto || 300,
                stacked: !!spec.apilado,
                fontFamily: 'inherit',
                toolbar: { show: false },
                zoom: { enabled: false },
                parentHeightOffset: 0,
                animations: { enabled: true, speed: 350, dynamicAnimation: { enabled: true, speed: 350 } },
            },
            series: spec.series || [],
            colors: spec.colores || undefined,
            dataLabels: { enabled: false },
            legend: { show: variasSeries, position: 'bottom', fontSize: '12px', markers: { size: 5 }, itemMargin: { horizontal: 8 } },
            tooltip: { theme: 'light', y: { formatter: formato } },
            noData: { text: 'Sin datos en el período', style: { color: '#878a99', fontSize: '13px' } },
            states: { hover: { filter: { type: 'darken', value: 0.9 } } },
        };
        if (nonce) { o.chart.nonce = nonce; } // CSP: ApexCharts usa el nonce en el <style> que inyecta

        if (esDona) {
            o.labels = spec.labels || [];
            o.stroke = { width: 2, colors: ['#ffffff'] }; // separación de 2px entre segmentos
            o.dataLabels = { enabled: true, formatter: function (v) { return v >= 4 ? Math.round(v) + '%' : ''; }, dropShadow: { enabled: false } };
            o.plotOptions = { pie: { donut: { size: '66%', labels: { show: true,
                value: { formatter: function (v) { return formato(Number(v)); } },
                total: { show: true, label: 'Total', formatter: function (w) {
                    return formato(w.globals.seriesTotals.reduce(function (a, b) { return a + b; }, 0));
                } } } } } };
            return o;
        }

        o.xaxis = {
            categories: spec.categorias || [],
            labels: { rotate: -45, rotateAlways: false, hideOverlappingLabels: true, style: { colors: '#878a99', fontSize: '11px' } },
            axisBorder: { color: '#e9ebec' },
            axisTicks: { color: '#e9ebec' },
            tickAmount: spec.horizontal ? undefined : Math.min(15, (spec.categorias || []).length),
        };
        o.yaxis = {
            min: 0,
            max: spec.formato === 'porcentaje' ? 100 : undefined,
            forceNiceScale: true,
            labels: { formatter: formato, style: { colors: '#878a99', fontSize: '11px' } },
        };
        o.grid = { borderColor: '#eef0f3', strokeDashArray: 3, padding: { left: 8, right: 8 } };

        if (spec.horizontal) {
            // En barras horizontales el eje de valores es X.
            o.xaxis.labels = { formatter: formato, style: { colors: '#878a99', fontSize: '11px' } };
            o.yaxis = { labels: { style: { colors: '#495057', fontSize: '11px' }, maxWidth: 240 } };
        }

        if (tipo === 'bar') {
            o.plotOptions = { bar: {
                horizontal: !!spec.horizontal,
                borderRadius: 4,
                borderRadiusApplication: 'end',
                borderRadiusWhenStacked: 'last',
                columnWidth: '62%',
                barHeight: '62%',
            } };
            o.stroke = { show: true, width: 2, colors: ['transparent'] }; // separación de 2px entre barras
            o.tooltip.shared = !!spec.apilado;
            o.tooltip.intersect = !spec.apilado;
        } else {
            o.stroke = { width: 2, curve: 'smooth' };
            o.markers = { size: 0, hover: { size: 5 } };
            o.tooltip.shared = true;     // línea vertical con todos los valores del día
            o.tooltip.intersect = false;
            if (tipo === 'area') {
                o.fill = { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.22, opacityTo: 0.02, stops: [0, 95] } };
            }
        }

        return o;
    }

    /** Sólo lo que cambia con los filtros (datos, categorías, etiquetas, colores). */
    function opcionesActualizacion(spec) {
        var o = { series: spec.series || [] };
        if (spec.tipo === 'donut') {
            o.labels = spec.labels || [];
        } else {
            o.xaxis = { categories: spec.categorias || [], tickAmount: spec.horizontal ? undefined : Math.min(15, (spec.categorias || []).length) };
        }
        if (spec.colores) { o.colors = spec.colores; }
        return o;
    }

    function avisar(tipo, mensaje) {
        window.dispatchEvent(new CustomEvent('fr-toast', { detail: { type: tipo, message: mensaje } }));
    }

    function registrar() {
        if (registrado || !window.Alpine) {
            return;
        }
        registrado = true;
        var Alpine = window.Alpine;

        /* ================================================================
         * Visor de páginas (detalle editable y consulta de sólo lectura)
         *
         * Atributos del elemento raíz:
         *   data-paginas  JSON [{numero, url}, ...]
         *   data-pagina   página inicial
         *   data-sync     "livewire" = sincroniza con la propiedad $paginaActual del componente
         *
         * Cambia de página cuando:
         *   - se hace clic o foco en un elemento con data-fr-page="N" (campos, chips);
         *   - llega el evento de ventana "fr-page" con detail.page;
         *   - cambia $paginaActual en Livewire (si data-sync="livewire").
         * ================================================================ */
        Alpine.data('frViewer', function () {
            // El canal se guarda fuera del estado reactivo de Alpine (un Proxy rompería postMessage).
            var canal = null;
            var alCerrar = null;

            return {
                paginas: [],
                idx: 0,
                zoom: 1,
                rot: 0,
                version: 0,
                arrastre: null,
                sync: false,

                init: function () {
                    var self = this;
                    var el = this.$el;

                    try {
                        this.paginas = JSON.parse(el.dataset.paginas || '[]');
                    } catch (e) {
                        this.paginas = [];
                        console.error('[FormReader] data-paginas no es un JSON válido', e);
                    }

                    this.sync = el.dataset.sync === 'livewire';
                    this.irNumero(Number(el.dataset.pagina || 1));

                    // Livewire -> visor
                    if (this.sync && this.$wire && typeof this.$wire.$watch === 'function') {
                        this.$wire.$watch('paginaActual', function (valor) {
                            self.irNumero(valor);
                        });
                    }

                    // Cualquier cambio de página, zoom, rotación o recarga actualiza la imagen.
                    ['idx', 'zoom', 'rot', 'version'].forEach(function (prop) {
                        self.$watch(prop, function () { self.aplicar(); });
                    });
                    // visor -> Livewire
                    this.$watch('idx', function () { self.informar(); });

                    // Modo dos pantallas: recibe órdenes del formulario abierto en la otra ventana.
                    canal = abrirCanal(el.dataset.canal);
                    if (canal) {
                        canal.onmessage = function (ev) {
                            var d = ev.data || {};
                            if (d.tipo === 'pagina') { self.irNumero(d.pagina); }
                            if (d.tipo === 'recargar') { self.recargar(); }
                            if (d.tipo === 'ping') { self.anunciar('visor-abierto'); }
                        };
                        this.$watch('idx', function () { self.anunciar('pagina-visor'); });
                        alCerrar = function () { self.anunciar('visor-cerrado'); };
                        window.addEventListener('pagehide', alCerrar);
                        this.anunciar('visor-abierto');
                    }

                    this.$nextTick(function () { self.aplicar(); });
                },

                destroy: function () {
                    if (alCerrar) { window.removeEventListener('pagehide', alCerrar); }
                    if (canal) { canal.close(); canal = null; }
                },

                anunciar: function (tipo) {
                    if (!canal) { return; }
                    try { canal.postMessage({ tipo: tipo, pagina: this.actual ? this.actual.numero : null }); } catch (e) { /* sin acción */ }
                },

                /* ---------- Pantalla completa (requiere un clic del usuario) ---------- */
                get textoPantalla() { return this.enPantallaCompleta ? '⤡ Salir de pantalla completa' : '⤢ Pantalla completa'; },
                enPantallaCompleta: false,
                pantallaCompleta: function () {
                    var self = this;
                    var doc = document;
                    if (doc.fullscreenElement) {
                        doc.exitFullscreen().then(function () { self.enPantallaCompleta = false; self.aplicar(); });
                    } else if (doc.documentElement.requestFullscreen) {
                        doc.documentElement.requestFullscreen().then(function () {
                            self.enPantallaCompleta = true;
                            setTimeout(function () { self.aplicar(); }, 150);
                        }).catch(function () { avisar('warning', 'El navegador no permitió la pantalla completa. Use F11.'); });
                    }
                },
                alCambiarPantalla: function () {
                    this.enPantallaCompleta = !!document.fullscreenElement;
                    this.aplicar();
                },

                /* ---------- Getters usados en el HTML ---------- */
                get actual() { return this.paginas[this.idx] || null; },
                get hayPaginas() { return this.paginas.length > 0; },
                get sinPaginas() { return this.paginas.length === 0; },
                get variasPaginas() { return this.paginas.length > 1; },
                get noAnterior() { return this.idx <= 0; },
                get noSiguiente() { return this.idx >= this.paginas.length - 1; },
                get etiqueta() {
                    return this.actual ? 'Página ' + this.actual.numero + ' de ' + this.paginas.length : 'Sin páginas';
                },
                get porcentaje() { return Math.round(this.zoom * 100) + '%'; },
                get urlActual() { return this.src(this.actual); },
                get claseStage() { return this.arrastre ? 'is-dragging' : ''; },
                get miniaturas() {
                    var self = this;
                    return this.paginas.map(function (p, i) {
                        return {
                            numero: p.numero,
                            indice: i,
                            src: self.src(p),
                            titulo: 'Página ' + p.numero,
                            clase: i === self.idx ? 'is-active' : '',
                        };
                    });
                },

                /* ---------- Navegación ---------- */
                src: function (p) {
                    if (!p) { return ''; }
                    if (!this.version) { return p.url; }
                    return p.url + (p.url.indexOf('?') >= 0 ? '&' : '?') + 'v=' + this.version;
                },
                irNumero: function (numero) {
                    numero = Number(numero);
                    for (var i = 0; i < this.paginas.length; i++) {
                        if (Number(this.paginas[i].numero) === numero) {
                            if (i !== this.idx) {
                                this.idx = i;
                                if (this.$refs.stage) { this.$refs.stage.scrollTo(0, 0); }
                            }
                            return;
                        }
                    }
                },
                informar: function () {
                    if (!this.sync || !this.$wire || !this.actual) { return; }
                    var numero = Number(this.actual.numero);
                    if (Number(this.$wire.paginaActual) !== numero) {
                        // false = sin petición inmediata; viaja en la próxima petición de Livewire.
                        this.$wire.$set('paginaActual', numero, false);
                    }
                },
                anterior: function () { if (this.idx > 0) { this.idx--; } },
                siguiente: function () { if (this.idx < this.paginas.length - 1) { this.idx++; } },
                seleccionar: function (e) { this.idx = Number(e.currentTarget.dataset.indice || 0); },
                acercar: function () { this.zoom = Math.min(Math.round((this.zoom + 0.25) * 100) / 100, 4); },
                alejar: function () { this.zoom = Math.max(Math.round((this.zoom - 0.25) * 100) / 100, 0.5); },
                rotar: function () { this.rot = (this.rot + 90) % 360; },
                ajustar: function () { this.zoom = 1; this.rot = 0; },
                recargar: function () { this.version = Date.now(); },

                /* ---------- Eventos externos ---------- */
                alEvento: function (e) {
                    if (e && e.detail && e.detail.page) { this.irNumero(e.detail.page); }
                },
                alEnfocar: function (e) {
                    var el = e.target && e.target.closest ? e.target.closest('[data-fr-page]') : null;
                    if (el) { this.irNumero(el.dataset.frPage); }
                },

                /* ---------- Zoom con rueda y arrastre ---------- */
                rueda: function (e) {
                    if (!e.ctrlKey) { return; }
                    e.preventDefault();
                    if (e.deltaY < 0) { this.acercar(); } else { this.alejar(); }
                },
                iniciarArrastre: function (e) {
                    var s = this.$refs.stage;
                    this.arrastre = { x: e.clientX, y: e.clientY, l: s.scrollLeft, t: s.scrollTop };
                },
                arrastrar: function (e) {
                    if (!this.arrastre) { return; }
                    var s = this.$refs.stage;
                    s.scrollLeft = this.arrastre.l - (e.clientX - this.arrastre.x);
                    s.scrollTop = this.arrastre.t - (e.clientY - this.arrastre.y);
                },
                soltar: function () { this.arrastre = null; },

                /* ---------- Aplica imagen, tamaño y rotación (CSSOM, permitido por la CSP) ---------- */
                aplicar: function () {
                    var img = this.$refs.img;
                    var stage = this.$refs.stage;
                    if (!img || !this.actual) { return; }

                    var base = stage ? Math.max(stage.clientWidth - 32, 200) : 800;
                    img.style.width = Math.round(base * this.zoom) + 'px';
                    img.style.transform = 'rotate(' + this.rot + 'deg)';
                    img.alt = 'Página ' + this.actual.numero;

                    var url = this.src(this.actual);
                    if (img.getAttribute('src') !== url) { img.setAttribute('src', url); }
                },
            };
        });

        /* ================================================================
         * Botón "Dos pantallas" (detalle combinado)
         *
         * Atributos del botón: data-visor-url, data-form-url, data-ventana.
         * 1) Abre el visor en una ventana nueva (debe ser en el clic, o el navegador la bloquea).
         * 2) Cambia esta ventana a la página que sólo tiene el formulario.
         * ================================================================ */
        Alpine.data('frDosPantallas', function () {
            return {
                abrir: function (e) {
                    var el = e.currentTarget;
                    var ventana = abrirVentanaVisor(el.dataset.visorUrl, el.dataset.ventana);

                    if (!ventana) {
                        avisar('warning', 'El navegador bloqueó la ventana del visor. Permita las ventanas emergentes para este sitio e intente de nuevo.');
                        return;
                    }
                    window.location.assign(el.dataset.formUrl);
                },
            };
        });

        /* ================================================================
         * Formulario en modo dos pantallas (página "editor")
         *
         * Atributos del elemento raíz: data-canal, data-visor-url, data-ventana.
         * - Al enfocar o hacer clic en un elemento con data-fr-page, el visor de la otra
         *   ventana salta a esa página.
         * - Muestra si el visor está conectado y permite volver a abrirlo.
         * - Reenvía la orden de recargar imágenes (evento "fr-visor-recargar").
         * ================================================================ */
        Alpine.data('frEmisor', function () {
            var canal = null;

            return {
                conectado: false,
                compatible: true,

                init: function () {
                    var self = this;
                    canal = abrirCanal(this.$el.dataset.canal);
                    this.compatible = !!canal;

                    if (canal) {
                        canal.onmessage = function (ev) {
                            var d = ev.data || {};
                            if (d.tipo === 'visor-abierto' || d.tipo === 'pagina-visor') { self.conectado = true; }
                            if (d.tipo === 'visor-cerrado') { self.conectado = false; }
                        };
                        this.enviar({ tipo: 'ping' }); // ¿el visor ya estaba abierto?
                    }
                },

                destroy: function () {
                    if (canal) { canal.close(); canal = null; }
                },

                get textoEstado() {
                    if (!this.compatible) { return 'Navegador sin sincronización'; }
                    return this.conectado ? '● Visor conectado' : '○ Visor cerrado';
                },
                get claseEstado() {
                    if (!this.compatible) { return 'fr-badge-warning'; }
                    return this.conectado ? 'fr-badge-success' : 'fr-badge-secondary';
                },
                get visorCerrado() { return this.compatible && !this.conectado; },

                enviar: function (mensaje) {
                    if (!canal) { return; }
                    try { canal.postMessage(mensaje); } catch (e) { /* sin acción */ }
                },

                /* Foco o clic en un campo -> el visor muestra su página. */
                alEnfocar: function (e) {
                    var el = e.target && e.target.closest ? e.target.closest('[data-fr-page]') : null;
                    if (el) { this.enviar({ tipo: 'pagina', pagina: Number(el.dataset.frPage) }); }
                },

                recargarVisor: function () { this.enviar({ tipo: 'recargar' }); },

                abrirVisor: function (e) {
                    var el = e && e.currentTarget && e.currentTarget.dataset.visorUrl ? e.currentTarget : this.$el;
                    var ventana = abrirVentanaVisor(el.dataset.visorUrl, el.dataset.ventana);
                    if (!ventana) {
                        avisar('warning', 'El navegador bloqueó la ventana del visor. Permita las ventanas emergentes para este sitio.');
                    }
                },
            };
        });

        /* ================================================================
         * Gráfico del panel de control (ApexCharts)
         *
         * Atributos: data-clave (nombre del gráfico), data-spec (JSON con la especificación inicial).
         * Escucha el evento "fr-dashboard" (detail.graficos[clave]) y actualiza los datos sin
         * volver a crear el gráfico. Acepta ApexCharts cargado con <script> tradicional
         * (window.ApexCharts), por @assets del panel o por Vite. Si aún no está cargado
         * (script con defer/async o al final del body), espera hasta 15 segundos.
         * ================================================================ */
        Alpine.data('frChart', function () {
            var grafico = null;      // instancia de ApexCharts (fuera del estado reactivo)
            var pendiente = null;    // datos que llegaron antes de que el gráfico existiera

            return {
                sinLibreria: false,
                clave: '',

                init: function () {
                    var spec = {};
                    try {
                        spec = JSON.parse(this.$el.dataset.spec || '{}');
                    } catch (e) {
                        console.error('[FormReader] data-spec inválido', e);
                    }
                    this.clave = this.$el.dataset.clave || '';
                    this.montar(spec, 0);
                },

                montar: function (spec, intento) {
                    var self = this;
                    var Apex = obtenerApex();
                    if (!Apex) {
                        if (intento < 150) {
                            setTimeout(function () { self.montar(spec, intento + 1); }, 100);
                        } else {
                            this.sinLibreria = true;
                            console.error('[FormReader] ApexCharts no está disponible. Revise que el <script> de ApexCharts cargue (pestaña Red) y que la CSP lo permita.');
                        }
                        return;
                    }
                    this.sinLibreria = false;

                    var contenedor = this.$el.closest('[data-nonce]');
                    var nonce = contenedor ? contenedor.dataset.nonce : '';

                    try {
                        var nuevo = new Apex(this.$refs.lienzo, opcionesApex(spec, nonce));
                        nuevo.render().then(function () {
                            grafico = nuevo; // recién ahora acepta actualizaciones
                            if (pendiente) { grafico.updateOptions(opcionesActualizacion(pendiente), false, true); pendiente = null; }
                        });
                    } catch (e) {
                        console.error('[FormReader] No se pudo crear el gráfico ' + this.clave, e);
                    }
                },

                actualizar: function (e) {
                    var d = (e && e.detail) || {};
                    if (Array.isArray(d)) { d = d[0] || {}; }
                    var spec = d.graficos ? d.graficos[this.clave] : null;
                    if (!spec) { return; }
                    if (!grafico) { pendiente = spec; return; }
                    grafico.updateOptions(opcionesActualizacion(spec), false, true);
                },

                destroy: function () {
                    if (grafico) { grafico.destroy(); grafico = null; }
                },
            };
        });

        /* ================================================================
         * Reserva de edición del formulario (partial reserva.blade.php)
         *
         * Sólo se usa cuando el formulario está tomado por este usuario:
         *  - muestra la cuenta regresiva hasta que se libere por falta de cambios;
         *  - cada cambio en la página (input/change) renueva el plazo en el servidor,
         *    como máximo cada 30 s (o antes si falta menos de 1 minuto);
         *  - al llegar a 0 pide al servidor el estado (la página pasa a sólo lectura);
         *  - al salir de la página libera la reserva con navigator.sendBeacon.
         * Atributos: data-segundos, data-clave, data-url, data-token, data-csrf.
         * Cuando el servidor renueva la reserva, el elemento cambia de wire:key y este
         * componente se vuelve a crear con el nuevo plazo.
         * ================================================================ */
        Alpine.data('frReserva', function () {
            return {
                restante: 0,
                clave: '',
                ultimoAviso: 0,
                enviando: false,
                liberada: false,
                reloj: null,
                reintento: null,

                get tiempo() {
                    var s = Math.max(0, this.restante);
                    var m = Math.floor(s / 60);
                    var r = s % 60;
                    return (m < 10 ? '0' : '') + m + ':' + (r < 10 ? '0' : '') + r;
                },

                init: function () {
                    var self = this;
                    this.restante = parseInt(this.$el.dataset.segundos, 10) || 0;
                    this.clave = this.$el.dataset.clave || '';
                    this.ultimoAviso = Date.now();
                    this.reloj = setInterval(function () { self.tic(); }, 1000);
                },

                destroy: function () {
                    clearInterval(this.reloj);
                    clearInterval(this.reintento);
                },

                tic: function () {
                    if (this.restante > 0) {
                        this.restante--;
                        return;
                    }
                    // Plazo cumplido: el servidor decide (sólo redibuja si la reserva cambió).
                    // Se reintenta cada 10 s por si el reloj del navegador va adelantado.
                    clearInterval(this.reloj);
                    this.verificar();
                    var self = this;
                    this.reintento = setInterval(function () { self.verificar(); }, 10000);
                },

                verificar: function () {
                    if (this.$wire) { this.$wire.verificarReserva(this.clave); }
                },

                /** Un cambio en la página: renueva la reserva (con límite de frecuencia). */
                actividad: function () {
                    if (this.enviando || this.liberada || !this.$wire || this.restante <= 0) { return; }
                    var ahora = Date.now();
                    if (ahora - this.ultimoAviso < 30000 && this.restante > 60) { return; }

                    var self = this;
                    this.enviando = true;
                    this.ultimoAviso = ahora;
                    Promise.resolve(this.$wire.renovarReserva()).then(function (r) {
                        if (r && r.estado === 'propia' && r.segundos > 0) { self.restante = r.segundos; }
                    }).catch(function () { /* sin acción: el plazo sigue corriendo */ })
                      .then(function () { self.enviando = false; });
                },

                /** Al cerrar la pestaña, recargar o navegar: libera la reserva de esta pestaña. */
                salir: function () {
                    if (this.liberada || !navigator.sendBeacon) { return; }
                    var datos = new FormData();
                    datos.append('_token', this.$el.dataset.csrf || '');
                    datos.append('token', this.$el.dataset.token || '');
                    this.liberada = navigator.sendBeacon(this.$el.dataset.url, datos);
                },

                /** Volvió a la página desde la caché del navegador (botón Atrás): revisa la reserva. */
                volver: function (e) {
                    if (e && e.persisted) {
                        this.liberada = false;
                        this.verificar();
                    }
                },
            };
        });

        /* ================================================================
         * Notificación (evento Livewire "fr-toast" con type y message)
         * ================================================================ */
        Alpine.data('frToast', function () {
            return {
                visible: false,
                texto: '',
                tipo: 'success',
                temporizador: null,

                get clase() { return 'fr-alert-' + this.tipo; },

                mostrar: function (e) {
                    var d = (e && e.detail) || {};
                    if (Array.isArray(d)) { d = d[0] || {}; }
                    var self = this;
                    this.texto = d.message || '';
                    this.tipo = d.type || 'success';
                    this.visible = true;
                    clearTimeout(this.temporizador);
                    this.temporizador = setTimeout(function () { self.visible = false; }, 4000);
                },
            };
        });

        /* ================================================================
         * Mostrar / ocultar (filas de detalle en importaciones)
         * ================================================================ */
        Alpine.data('frToggle', function () {
            return {
                abierto: false,
                get etiqueta() { return this.abierto ? 'Ocultar' : 'Detalle'; },
                alternar: function () { this.abierto = !this.abierto; },
            };
        });

        /* ================================================================
         * Copiar valor al portapapeles (data-valor en el botón)
         * ================================================================ */
        Alpine.data('frCopiar', function () {
            return {
                copiado: false,
                get noCopiado() { return !this.copiado; },
                copiar: function (e) {
                    e.stopPropagation();
                    var self = this;
                    var valor = e.currentTarget.dataset.valor || '';
                    if (navigator.clipboard) { navigator.clipboard.writeText(valor); }
                    this.copiado = true;
                    setTimeout(function () { self.copiado = false; }, 1500);
                },
            };
        });

        /* ================================================================
         * Cargador de archivos / carpetas
         *
         * Atributos del elemento raíz:
         *   data-extensiones  JSON ["png","jpg",...]
         *   data-max-mb       tamaño máximo por archivo
         *
         * Sube los archivos DE A UNO con $wire.upload() para no topar con
         * max_file_uploads / post_max_size de PHP, y luego llama a registrar().
         * ================================================================ */
        Alpine.data('frUploader', function () {
            return {
                sobreZona: false,
                cola: [],
                subiendo: false,
                total: 0,
                hechos: 0,
                omitidos: 0,
                actual: '',
                erroresLocales: [],
                extensiones: [],
                maxMb: 50,

                init: function () {
                    var self = this;
                    try {
                        this.extensiones = JSON.parse(this.$el.dataset.extensiones || '[]');
                    } catch (e) {
                        this.extensiones = ['png', 'jpg', 'jpeg', 'tif', 'tiff', 'pdf'];
                    }
                    this.maxMb = Number(this.$el.dataset.maxMb || 50);

                    ['hechos', 'omitidos', 'total'].forEach(function (prop) {
                        self.$watch(prop, function () { self.aplicarBarra(); });
                    });
                },

                /* ---------- Getters usados en el HTML ---------- */
                get hayProgreso() { return this.total > 0; },
                get hayErrores() { return this.erroresLocales.length > 0; },
                get claseZona() { return this.sobreZona ? 'is-over' : ''; },
                get textoEstado() { return this.subiendo ? 'Subiendo ' + this.actual + '…' : 'Carga terminada'; },
                get textoConteo() { return this.hechos + ' de ' + this.total + ' · ' + this.omitidos + ' omitido(s)'; },
                get porcentaje() {
                    return this.total ? Math.round(((this.hechos + this.omitidos) / this.total) * 100) : 0;
                },

                /* ---------- Acciones del HTML ---------- */
                abrirArchivos: function () { this.$refs.archivos.click(); },
                abrirCarpeta: function () { this.$refs.carpeta.click(); },
                alSeleccionar: function (e) {
                    this.encolar(e.target.files);
                    e.target.value = '';
                },
                entrar: function () { this.sobreZona = true; },
                salir: function () { this.sobreZona = false; },
                alSoltar: function (e) {
                    this.sobreZona = false;
                    this.soltar(e);
                },

                aplicarBarra: function () {
                    if (this.$refs.barra) { this.$refs.barra.style.width = this.porcentaje + '%'; }
                },

                /* ---------- Lógica ---------- */
                extensionValida: function (nombre) {
                    var partes = String(nombre).split('.');
                    var ext = partes.length > 1 ? partes.pop().toLowerCase() : '';
                    return this.extensiones.indexOf(ext) >= 0;
                },

                encolar: function (fileList) {
                    var archivos = Array.prototype.slice.call(fileList || []);
                    for (var i = 0; i < archivos.length; i++) {
                        var file = archivos[i];
                        // Se ignoran archivos ocultos del sistema (.DS_Store, Thumbs.db) y formatos no válidos.
                        if (file.name.charAt(0) === '.' || !this.extensionValida(file.name)) { continue; }
                        if (file.size > this.maxMb * 1024 * 1024) {
                            this.omitidos++;
                            this.total++;
                            this.erroresLocales.push(file.name + ': supera ' + this.maxMb + ' MB.');
                            continue;
                        }
                        this.cola.push({ file: file, ruta: file.webkitRelativePath || file.relativePath || '' });
                        this.total++;
                    }
                    this.procesarCola();
                },

                /** Soporta arrastrar carpetas completas (API webkitGetAsEntry). */
                soltar: async function (event) {
                    var items = Array.prototype.slice.call((event.dataTransfer && event.dataTransfer.items) || []);
                    var entries = items
                        .map(function (it) { return it.webkitGetAsEntry ? it.webkitGetAsEntry() : null; })
                        .filter(Boolean);

                    if (!entries.length) {
                        this.encolar(event.dataTransfer.files);
                        return;
                    }

                    var files = [];
                    var recorrer = async function (entry, ruta) {
                        if (entry.isFile) {
                            var file = await new Promise(function (ok, err) { entry.file(ok, err); });
                            file.relativePath = ruta + file.name;
                            files.push(file);
                        } else if (entry.isDirectory) {
                            var reader = entry.createReader();
                            var lote;
                            do {
                                lote = await new Promise(function (ok, err) { reader.readEntries(ok, err); });
                                for (var j = 0; j < lote.length; j++) { await recorrer(lote[j], ruta + entry.name + '/'); }
                            } while (lote.length);
                        }
                    };

                    try {
                        for (var k = 0; k < entries.length; k++) { await recorrer(entries[k], ''); }
                    } catch (e) {
                        console.error('[FormReader] Error leyendo la carpeta', e);
                    }
                    this.encolar(files);
                },

                procesarCola: async function () {
                    if (this.subiendo) { return; }
                    this.subiendo = true;
                    var wire = this.$wire;

                    while (this.cola.length) {
                        var item = this.cola.shift();
                        this.actual = item.file.name;

                        try {
                            await new Promise(function (resolve, reject) {
                                wire.upload('archivo', item.file, resolve, reject);
                            });
                            var res = await wire.registrar(item.ruta || null);
                            if (res && res.ok) { this.hechos++; } else { this.omitidos++; }
                        } catch (e) {
                            console.error('[FormReader] Error subiendo', item.file.name, e);
                            this.omitidos++;
                            this.erroresLocales.push(item.file.name + ': el servidor rechazó la subida (revise el límite de tamaño de Livewire, PHP o del servidor web).');
                        }
                    }

                    this.subiendo = false;
                    this.actual = '';
                },
            };
        });
    }

    // Caso normal: el script está en el <head> y se registra cuando Alpine arranca.
    document.addEventListener('alpine:init', registrar);
    // Si el script se cargó después de Alpine (no recomendado), se registra igual para las próximas vistas.
    if (window.Alpine) { registrar(); }
})();
