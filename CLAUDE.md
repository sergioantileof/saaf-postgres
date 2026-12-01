# SAAF — Sistema de Gestión de Recaudación (K-LEU)

Guía para agregar funcionalidad siguiendo el orden de la plataforma sin afectar otros módulos.
Leer antes de modificar cualquier archivo.

## Stack

- Laravel 13 (Jetstream + Fortify + Sanctum), Livewire 4 con `csp_safe = true`, Passport (API), Spatie Permission.
- Base de datos: MySQL en producción (`.env.example`: `DB_CONNECTION=mysql`). El código antiguo usa SQL propio de MySQL
  (`IF()`, `DATE_FORMAT`, etc.). **El código nuevo debe funcionar en MySQL y PostgreSQL**: usar `CASE WHEN`, sin `ILIKE`,
  `regexp_replace` ni funciones de un solo motor.
- Front: plantilla Bootstrap 5 (clases `card custom-card`, `page-header-breadcrumb`, `btn btn-*-light`), jQuery, Select2,
  DataTables, SweetAlert2 y ApexCharts cargados en `components/web/script/js.blade.php`.
- Colas con driver `database` + Supervisor. Discos S3/SFTP; algunos procesos usan discos definidos en BD (`Traits/DiscoConexion`, tabla `discos`).

## Estructura y nombres

| Capa | Convención | Ejemplo |
|---|---|---|
| Rutas web | `routes/web.php`, un grupo por módulo con comentario `// RUTAS DEL MÓDULO PARA ...` y `Route::middleware(['auth:sanctum'])->prefix('modulo')` | `prefix('deudas')`, nombres `deudas`, `deudas.show`, `deudas.importar.resultado` |
| Controladores | `App\Http\Controllers\<Modulo>Controller`, métodos que devuelven `view('web.<modulo>.<accion>')` | `DeudaController@index` → `web.deudas.index` |
| Vistas de página | `resources/views/web/<modulo>/<accion>.blade.php` con `<x-app-layout>` y `<x-slot name="header">` | `web/deudas/index.blade.php` |
| Livewire | `App\Livewire\<Modulo>\<Modulo><Accion>`; vista `livewire/<modulo>/<modulo>-<accion>.blade.php`; se incrusta con `@livewire('<modulo>.<modulo>-<accion>', [...])` | `Deuda\DeudaTable` → `livewire.deuda.deuda-table` |
| Livewire de página completa | Sólo en módulos nuevos (FormReader, Callbot): `Route::livewire(...)`, layout `layouts.app` | `digitacion/formularios` |
| Modelos | `App\Models\<Singular>`, `$table` explícito, `$fillable`, relaciones en español | `Auxiliar` → `auxiliares` |
| Lógica de negocio | Antiguo: `App\Class\*Class` y `App\Helpers\*` (métodos estáticos). Nuevo: `App\Services\<Modulo>\*` | `Services/FormReader`, `Services/Callbot` |
| Procesos | Jobs en `App\Jobs\<Modulo>`, comandos en `App\Console\Commands\<Grupo>`; seguimiento en `AgendaProceso::createAgenda()/updateAgenda()` | `Commands/Importadores` |
| Excel | `App\Exports` / `App\Imports` (Maatwebsite Excel) | `DeudaReporteExportar` |
| Configuración de módulo | `config/<modulo>.php` con valores desde `.env` | `config/form_reader.php`, `config/callbot.php` |

Estilo del código existente: textos, variables y métodos en español; `where("columna", "=", $valor)` con comillas dobles;
`->when(!empty($filtro), fn ($q) => ...)` para filtros; filtros de grilla con `#[Url(as: 'x', except: '')]`.

## Multiempresa (obligatorio)

La mayoría de los modelos (123) aplican en `booted()` un global scope `'empresa'` con `Auth::user()->empresa_id`
y lo asignan en `creating`. Todo modelo nuevo con datos de negocio debe:

1. tener columna `empresa_id`;
2. copiar ese patrón de `booted()`;
3. en jobs y comandos (sin usuario autenticado) filtrar `empresa_id` explícitamente, porque el scope no se aplica.

Los modelos del módulo FormReader todavía **no** tienen `empresa_id`: pendiente si se usa con más de una empresa.

## Interfaz

- Avisos: `$this->dispatch('alerta', titulo: '...', icono: 'success|error|warning')`, que muestra SweetAlert (`public/assets/js/script.js`).
  `dispatch('error', titulo: ...)` también existe (`assets/js-app/main.js`).
- Modales Bootstrap: `$this->dispatch('modal', id: 'idModal', estado: 'show|hide')`.
- Refrescar grillas: `dispatch('actualizaTable')` o el listener del componente.
- Menú: `resources/views/components/web/zonas/menulateral.blade.php`. Cada opción va dentro de `@can('permiso.nombre')`.
  Los permisos (Spatie) se crean desde la UI de Roles (`Livewire/Role/PermisoCreate`) y se asignan a roles.
  Las rutas sólo exigen `auth:sanctum`: el permiso controla la visibilidad del menú.
- No usar `wire:navigate`: la plataforma recarga página completa (se quitó del módulo FormReader).
- CSP: Livewire es `csp_safe`, así que en las vistas sólo van nombres de métodos o propiedades, sin expresiones JS.
  La lógica de Alpine va en archivos JS (`public/vendor/<modulo>/*.js`) y los `<script>` llevan `nonce="{{ Vite::cspNonce() }}"`.

## Tablas compartidas: revisar el impacto antes de tocarlas

- **`auxiliares`** (`Auxiliar`): la usan
  - `Rendicion/Cuadratura`, `Cuadratura2`, `Class/CuadraturaRendicion`, `Class/CuadraturaSinRendicion`: `leftJoin auxiliares.key = deudas.identificador` **sin filtrar `titulo`**;
  - `Imports/Deuda3Importar`, `DeudaMultipleImportar`: filtran por `auxiliaresable_id` = cobro;
  - `Livewire/Auxiliares/AuxiliaresListado` y `Class/AuxiliarClass`: `Auxiliar::all()`.

  Al cargar catálogos nuevos aquí (por ejemplo los del OCR, unas 15.000 filas) filtrar siempre por `titulo`
  y agregar `->where('auxiliares.titulo', 'facturas')` en esos joins.
- **`deudas`** (`Deuda`): más de 100 columnas; las columnas visibles dependen de `ColumnaNomina` por cobro.
- **`estados`**: `estado_id` numérico usado directamente (1 = activo; 4 y 28 tienen significado en cuadraturas).
  Revisar los usos antes de reutilizar un ID.
- **`agrupadores`** (`Agrupador`, columna `modulo`): listas de configuración (por ejemplo `tabla_deuda_estados`).

## Módulos agregados recientemente

- **FormReader** (`digitacion/formularios`, nombres `form-reader.*`):
  - Código en `Services/FormReader`, `Livewire/FormReader`, `Jobs/FormReader`, `config/form_reader*.php` y `public/vendor/form-reader`.
  - Documentación completa: `Documentacion_Lector_Formularios.docx`.
  - Controlador activo: `App\Http\Controllers\FormReaderFileController` (raíz).
  - Hay copias antiguas sin uso que conviene eliminar:
    - `Http/Controllers/FormReader/FormReaderFileController.php`;
    - `Console/Commands/FormReader/{BatchImportForms,ImportFormsFromDisk}.php`, que duplican las firmas `form-reader:*` de `Console/Commands`.
- **Callbot** (`config/callbot.php`, `Services/Callbot`, `Livewire/Callbot`, `routes/callbot-webhooks.php` cargado desde `bootstrap/app.php`):
  - Programado en `routes/console.php`.

## Antes de entregar un cambio

1. Buscar todos los usos (`grep -rn`) de cada tabla, modelo, ruta, evento JS o configuración que se modifique.
2. No cambiar firmas públicas usadas por otros módulos. Si hace falta, agregar un método nuevo.
3. SQL compatible con MySQL y PostgreSQL. Índices nuevos mediante migración.
4. Modelos nuevos con el scope de empresa. Opciones de menú con `@can`.
5. Registrar comandos programados en `routes/console.php`. Hoy casi todo está comentado: confirmar cómo se ejecutan en producción.
6. Probar con `php -l` y en un entorno con datos reales antes de desplegar; después `php artisan optimize:clear` y `queue:restart`.

## Seguridad (no versionar secretos)

- No subir llaves ni credenciales al repositorio. Hoy están versionados:
  - `laravel-gcs.json` (cuenta de servicio de Google Cloud);
  - `storage/secrets/passport_*.key`.
- No dejar rutas de depuración sin `auth`, como `/document` al inicio de `routes/web.php`.
- `routes/web1.php` está referenciado en `bootstrap/app.php` pero no existe en el repositorio.
- El repositorio no incluye `composer.json`, `database/migrations` ni `tests`. Los cambios de esquema se entregan como migraciones nuevas.
