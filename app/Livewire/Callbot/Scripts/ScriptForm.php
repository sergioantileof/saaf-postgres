<?php

namespace App\Livewire\Callbot\Scripts;

use App\Enums\ScriptMode;
use App\Models\CallScript;
use App\Services\Callbot\ScriptRenderer;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

/**
 * Mantenedor de guiones: crear y editar, con vista previa usando datos de ejemplo.
 */
#[Layout('layouts.app')]
#[Title('Guion de llamado')]
class ScriptForm extends Component
{
    public ?CallScript $script = null;

    public string $name = '';
    public string $code = '';
    public string $description = '';
    public string $mode = 'script';
    public string $body = '';
    public array $questions = [''];
    public string $closing_message = '';
    public string $conversation_instructions = '';
    public string $voice = '';
    public string $language = '';
    public bool $is_active = true;

    public function mount(?CallScript $script = null): void
    {
        $this->mode = config('callbot.bot.default_mode', 'script');

        if ($script?->exists) {
            $this->script = $script;
            $this->fill($script->only(['name', 'code', 'is_active']));
            $this->description = (string) $script->description;
            $this->mode = $script->mode->value;
            $this->body = $script->body;
            $this->questions = $script->questions ?: [''];
            $this->closing_message = $script->closing_message;
            $this->conversation_instructions = (string) $script->conversation_instructions;
            $this->voice = (string) $script->voice;
            $this->language = (string) $script->language;
        } else {
            // Plantilla sugerida para un guion nuevo
            $this->body = 'Le llamamos para recordarle que mantiene un saldo pendiente de {monto_palabras}, '
                .'correspondiente al documento {documento}, con vencimiento el {fecha_vencimiento}.';
            $this->questions = ['¿Podría indicarnos en qué fecha realizará el pago?'];
            $this->closing_message = 'Muchas gracias por su tiempo, {primer_nombre}. Que tenga un buen día.';
        }
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'code' => ['required', 'string', 'max:60', 'regex:/^[A-Z0-9_]+$/',
                Rule::unique('call_scripts', 'code')->ignore($this->script?->id)],
            'description' => 'nullable|string|max:255',
            'mode' => ['required', Rule::enum(ScriptMode::class)],
            'body' => 'required|string|max:3000',
            'questions' => 'array|max:5',
            'questions.*' => 'nullable|string|max:300',
            'closing_message' => 'required|string|max:600',
            'conversation_instructions' => 'nullable|string|max:3000',
            'voice' => 'nullable|string|max:60',
            'language' => 'nullable|string|max:10',
            'is_active' => 'boolean',
        ];
    }

    protected function messages(): array
    {
        return [
            'code.regex' => 'El código solo admite mayúsculas, números y guion bajo (ej: MORA_30).',
            'questions.max' => 'Máximo 5 preguntas por guion.',
        ];
    }

    public function updatedCode(): void
    {
        $this->code = Str::upper(Str::slug($this->code, '_'));
    }

    public function addQuestion(): void
    {
        if (count($this->questions) < 5) {
            $this->questions[] = '';
        }
    }

    public function removeQuestion(int $index): void
    {
        unset($this->questions[$index]);
        $this->questions = array_values($this->questions) ?: [''];
    }

    /** Inserta una variable al final del cuerpo del guion */
    public function insertPlaceholder(string $placeholder): void
    {
        if (array_key_exists($placeholder, CallScript::PLACEHOLDERS)) {
            $this->body = rtrim($this->body).' '.$placeholder;
        }
    }

    #[Computed]
    public function preview(): array
    {
        $renderer = app(ScriptRenderer::class);

        return [
            'body' => $renderer->preview($this->body),
            'questions' => array_map(fn ($q) => $renderer->preview($q), array_filter($this->questions, fn ($q) => trim((string) $q) !== '')),
            'closing' => $renderer->preview($this->closing_message),
        ];
    }

    public function save()
    {
        $data = $this->validate();
        $data['questions'] = array_values(array_filter(array_map('trim', $data['questions'] ?? []), fn ($q) => $q !== ''));

        if ($data['mode'] === ScriptMode::Script->value && $data['questions'] === []) {
            $this->addError('questions', 'El modo guion fijo requiere al menos una pregunta para capturar la respuesta del cliente.');

            return null;
        }

        foreach (['description', 'conversation_instructions', 'voice', 'language'] as $nullable) {
            $data[$nullable] = $data[$nullable] ?: null;
        }

        try {
            if ($this->script) {
                $changed = $this->script->body !== $data['body'] || $this->script->questions !== $data['questions'];
                $this->script->update($data + [
                    'updated_by' => auth()->id(),
                    'version' => $this->script->version + ($changed ? 1 : 0),
                ]);
            } else {
                $this->script = CallScript::create($data + ['created_by' => auth()->id()]);
            }

            session()->flash('cb-success', 'Guion guardado correctamente.');

            return $this->redirectRoute('callbot.scripts.index', navigate: true);
        } catch (Throwable $e) {
            Log::error('[Callbot] Error guardando guion', ['error' => $e->getMessage()]);
            $this->dispatch('cb-toast', type: 'error', message: 'No fue posible guardar el guion.');

            return null;
        }
    }

    public function render()
    {
        return view('livewire.callbot.scripts.script-form', [
            'placeholders' => CallScript::PLACEHOLDERS,
            'modes' => ScriptMode::cases(),
        ])->layout(config('callbot.ui.layout'));
    }
}
