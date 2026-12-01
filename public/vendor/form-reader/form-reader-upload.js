/* Lector de formularios — cargador de archivos (Alpine) */
    /**
     * Componente Alpine del cargador. Archivo JS externo: Blade no lo procesa, así que
     * el texto con arrobas o llaves no se interpreta como directiva.
     * Sube los archivos de a uno con this.$wire.upload() para no topar con
     * max_file_uploads / post_max_size de PHP en carpetas grandes.
     */
window.frUploader = ({ extensiones, maxMb }) => ({
    over: false,
    cola: [],
    subiendo: false,
    total: 0,
    hechos: 0,
    omitidos: 0,
    actual: '',
    erroresLocales: [], // errores detectados en el navegador (tamaño, red)

    get porcentaje() {
        return this.total ? Math.round(((this.hechos + this.omitidos) / this.total) * 100) : 0;
    },

    extensionValida(nombre) {
        const ext = (nombre.split('.').pop() || '').toLowerCase();
        return extensiones.includes(ext);
    },

    encolar(fileList) {
        for (const file of Array.from(fileList)) {
            // Se ignoran archivos ocultos del sistema (.DS_Store, Thumbs.db) y formatos no válidos.
            if (file.name.startsWith('.') || !this.extensionValida(file.name)) {
                continue;
            }
            if (file.size > maxMb * 1024 * 1024) {
                this.omitidos++;
                this.total++;
                this.erroresLocales.push(`${file.name}: supera ${maxMb} MB.`);
                continue;
            }
            this.cola.push({ file, ruta: file.webkitRelativePath || file.relativePath || '' });
            this.total++;
        }
        this.procesarCola();
    },

    /** Soporta arrastrar carpetas completas (API webkitGetAsEntry). */
    async soltar(event) {
        const items = Array.from(event.dataTransfer.items || []);
        const entries = items.map(i => i.webkitGetAsEntry && i.webkitGetAsEntry()).filter(Boolean);

        if (!entries.length) {
            this.encolar(event.dataTransfer.files);
            return;
        }

        const files = [];
        const recorrer = async (entry, ruta) => {
            if (entry.isFile) {
                const file = await new Promise((ok, err) => entry.file(ok, err));
                file.relativePath = ruta + file.name;
                files.push(file);
            } else if (entry.isDirectory) {
                const reader = entry.createReader();
                let lote;
                do {
                    lote = await new Promise((ok, err) => reader.readEntries(ok, err));
                    for (const e of lote) await recorrer(e, ruta + entry.name + '/');
                } while (lote.length);
            }
        };

        try {
            for (const entry of entries) await recorrer(entry, '');
        } catch (e) {
            console.error('[FormReader] Error leyendo la carpeta', e);
        }
        this.encolar(files);
    },

    async procesarCola() {
        if (this.subiendo) return;
        this.subiendo = true;

        while (this.cola.length) {
            const { file, ruta } = this.cola.shift();
            this.actual = file.name;

            try {
                await new Promise((resolve, reject) => {
                    this.$wire.upload('archivo', file, resolve, reject);
                });
                const res = await this.$wire.registrar(ruta || null);
                res && res.ok ? this.hechos++ : this.omitidos++;
            } catch (e) {
                console.error('[FormReader] Error subiendo', file.name, e);
                this.omitidos++;
                this.erroresLocales.push(`${file.name}: error de red al subir.`);
            }
        }

        this.subiendo = false;
        this.actual = '';
    },
});
