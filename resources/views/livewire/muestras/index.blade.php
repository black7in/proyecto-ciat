<?php

use App\Models\Muestra;
use App\Models\Cliente;
use App\Models\Unidades;
use App\Models\Semilla;
use App\Models\Vegetal;
use App\Models\Insecto;
use App\Models\Acaro;

use App\Enums\TipoMuestra;
use App\Enums\EstadoMuestra;
use App\Enums\TipoSemilla;
use App\Enums\ParteVegetal;

use Livewire\WithPagination;
use Livewire\Volt\Component;

new class extends Component {
    use WithPagination;

    /* --------- Filtros / UI --------- */
    public string $search = '';

    /* --------- Form Muestra --------- */
    public ?int $editingId = null;

    public ?int $cliente_id = null;
    public string $codigo = '';
    public ?string $fecha_muestreo = null;
    public string $fecha_recepcion = '';
    public string $tipo = 'semilla';
    public string $estado = 'recibida';
    public ?string $cantidad = null; // será decimal, pero el input es string
    public ?int $unidad_id = null;
    public ?string $observaciones = null;

    // Subtipos:
    public ?string $tamano_semilla = null;
    public ?int $semilla_id = null;

    public ?string $parte_vegetal = null;
    public ?int $vegetal_id = null;

    public ?int $insecto_id = null;
    public ?int $acaro_id = null;

    /* --------- Quick Create Cliente --------- */
    public string $qc_nombre = '';
    public ?string $qc_apellido = '';
    public ?string $qc_direccion = '';
    public ?string $qc_cel = '';
    public ?string $qc_email = '';
    public string $qc_tipo = 'productor';

    /* --------- Select options (render) --------- */
    public array $clienteOptions = [];
    public array $unidadOptions = [];
    public array $semillaOptions = [];
    public array $vegetalOptions = [];
    public array $insectoOptions = [];
    public array $acaroOptions = [];

    public array $tipoOptions = [];
    public array $estadoOptions = [];
    public array $tamanoSemillaOptions = [];
    public array $parteVegetalOptions = [];

    /* --------- Rules --------- */
    protected function rules(): array
    {
        $rules = [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'codigo' => ['required', 'string', 'max:255', 'unique:muestras,codigo,' . $this->editingId],
            'fecha_muestreo' => ['nullable', 'date'],
            'fecha_recepcion' => ['required', 'date'],
            'tipo' => ['required', 'in:' . implode(',', array_column(TipoMuestra::cases(), 'value'))],
            'estado' => ['required', 'in:' . implode(',', array_column(EstadoMuestra::cases(), 'value'))],
            'cantidad' => ['nullable', 'numeric'], // el cast final es decimal(10,2)
            'unidad_id' => ['nullable', 'exists:unidades,id'],
            'observaciones' => ['nullable', 'string'],

            'tamano_semilla' => ['nullable', 'in:' . implode(',', array_column(TipoSemilla::cases(), 'value'))],
            'semilla_id' => ['nullable', 'exists:semillas,id'],

            'parte_vegetal' => ['nullable', 'in:' . implode(',', array_column(ParteVegetal::cases(), 'value'))],
            'vegetal_id' => ['nullable', 'exists:vegetales,id'],

            'insecto_id' => ['nullable', 'exists:insectos,id'],
            'acaro_id' => ['nullable', 'exists:acaros,id'],
        ];

        // Reglas condicionales por subtipo
        if ($this->tipo === 'semilla') {
            $rules['semilla_id'] = ['required', 'exists:semillas,id'];
        }
        if ($this->tipo === 'vegetal') {
            $rules['vegetal_id'] = ['required', 'exists:vegetales,id'];
        }
        if ($this->tipo === 'insecto') {
            $rules['insecto_id'] = ['required', 'exists:insectos,id'];
        }
        if ($this->tipo === 'acaro') {
            $rules['acaro_id'] = ['required', 'exists:acaros,id'];
        }

        return $rules;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    /* --------- Actions --------- */
    public function create()
    {
        $this->resetForm();
        $this->modal('muestra-form')->show();
    }

    public function edit(int $id)
    {
        $m = Muestra::findOrFail($id);
        $this->editingId = $m->id;
        $this->cliente_id = $m->cliente_id;
        $this->codigo = (string) $m->codigo;
        $this->fecha_muestreo = optional($m->fecha_muestreo)->format('Y-m-d');
        $this->fecha_recepcion = $m->fecha_recepcion?->format('Y-m-d') ?? now()->format('Y-m-d');
        $this->tipo = $m->tipo->value ?? (string) $m->tipo;
        $this->estado = $m->estado->value ?? (string) $m->estado;
        $this->cantidad = $m->cantidad !== null ? (string) $m->cantidad : null;
        $this->unidad_id = $m->unidad_id;
        $this->observaciones = $m->observaciones;

        $this->tamano_semilla = is_null($m->tamano_semilla) ? null : (is_string($m->tamano_semilla) ? $m->tamano_semilla : $m->tamano_semilla->value);
        $this->semilla_id = $m->semilla_id;

        $this->parte_vegetal = is_null($m->parte_vegetal) ? null : (is_string($m->parte_vegetal) ? $m->parte_vegetal : $m->parte_vegetal->value);
        $this->vegetal_id = $m->vegetal_id;

        $this->insecto_id = $m->insecto_id;
        $this->acaro_id = $m->acaro_id;

        $this->modal('muestra-form')->show();
    }

    public function save()
    {
        $data = $this->validate();

        // Normaliza codigo a upper/trim (el modelo también lo hace, pero por si acaso)
        $data['codigo'] = mb_strtoupper(trim($data['codigo']), 'UTF-8');

        // Asegura nulls correctos por subtipo
        if ($data['tipo'] !== 'semilla') {
            $data['tamano_semilla'] = null;
            $data['semilla_id'] = null;
        }
        if ($data['tipo'] !== 'vegetal') {
            $data['parte_vegetal'] = null;
            $data['vegetal_id'] = null;
        }
        if ($data['tipo'] !== 'insecto') {
            $data['insecto_id'] = null;
        }
        if ($data['tipo'] !== 'acaro') {
            $data['acaro_id'] = null;
        }

        // cantidad: guarda decimal o null
        if ($data['cantidad'] === '' || $data['cantidad'] === null) {
            $data['cantidad'] = null;
        }

        if ($this->editingId) {
            Muestra::findOrFail($this->editingId)->update($data);
            $this->dispatch('notify', text: 'Muestra actualizada correctamente.', variant: 'success');
        } else {
            Muestra::create($data);
            $this->dispatch('notify', text: 'Muestra creada correctamente.', variant: 'success');
        }

        $this->modal('muestra-form')->close();
        $this->resetForm();
        $this->resetPage();
    }

    public ?int $deletingId = null;

    public function confirmDelete(int $id)
    {
        $this->deletingId = $id;
        $this->modal('confirm-delete')->show();
    }

    public function delete()
    {
        if ($this->deletingId) {
            Muestra::findOrFail($this->deletingId)->delete();
            $this->dispatch('notify', text: 'Muestra eliminada.', variant: 'success');
        }
        $this->modal('confirm-delete')->close();
        $this->deletingId = null;
        $this->resetPage();
    }

    /* --------- Quick Create Cliente --------- */
    public function openQuickCliente()
    {
        $this->resetQuickCliente();
        $this->modal('cliente-form-quick')->show();
    }

    public function saveQuickCliente()
    {
        $validated = $this->validate([
            'qc_nombre' => ['required', 'string', 'min:2'],
            'qc_apellido' => ['nullable', 'string', 'min:2'],
            'qc_direccion' => ['nullable', 'string', 'min:3'],
            'qc_cel' => ['nullable', 'string', 'max:30'],
            'qc_email' => ['nullable', 'email', 'max:255'],
            'qc_tipo' => ['required', Rule::in(array_column(TipoCliente::cases(), 'value'))], // NUEVO
        ]);

        $cliente = Cliente::create([
            'nombre' => $this->qc_nombre,
            'apellido' => $this->qc_apellido,
            'direccion' => $this->qc_direccion,
            'cel' => $this->qc_cel,
            'email' => $this->qc_email,
            'tipo' => $this->qc_tipo, // NUEVO
        ]);

        // Cerrar modal, asignar en el form principal y refrescar opciones
        $this->cliente_id = $cliente->id;
        $this->loadSelectOptions();
        $this->modal('cliente-form-quick')->close();
        $this->dispatch('notify', text: 'Cliente creado y seleccionado.', variant: 'success');
    }

    private function resetQuickCliente(): void
    {
        $this->qc_nombre = '';
        $this->qc_apellido = $this->qc_direccion = $this->qc_cel = $this->qc_email = '';
        $this->qc_tipo = 'productor'; // NUEVO
    }

    /* --------- Data providers --------- */
    public function with(): array
    {
        // Listado
        $muestras = Muestra::query()
            ->with(['cliente', 'unidad', 'semilla', 'vegetal', 'insecto', 'acaro'])
            ->when($this->search, function ($q) {
                $s = trim($this->search);
                $q->where(function ($q) use ($s) {
                    $q->where('codigo', 'like', "%$s%")
                        ->orWhere('tipo', 'like', "%$s%")
                        ->orWhere('estado', 'like', "%$s%")
                        ->orWhereHas('cliente', fn($c) => $c->where('nombre', 'like', "%$s%")->orWhere('apellido', 'like', "%$s%"));
                });
            })
            ->orderByDesc('id')
            ->paginate(10);

        // Select options de catálogos (puedes optimizar con scopes/ordering)
        $this->loadSelectOptions();

        // Enums a [value => label]
        $this->tipoOptions = $this->enumToSelect(TipoMuestra::cases());
        $this->estadoOptions = $this->enumToSelect(EstadoMuestra::cases());
        $this->tamanoSemillaOptions = $this->enumToSelect(TipoSemilla::cases());
        $this->parteVegetalOptions = $this->enumToSelect(ParteVegetal::cases());

        return compact('muestras');
    }

    private function loadSelectOptions(): void
    {
        $this->clienteOptions = Cliente::query()
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get(['id', 'nombre', 'apellido'])
            ->map(fn($c) => ['id' => $c->id, 'text' => trim($c->nombre . ' ' . $c->apellido)])
            ->all();

        $this->unidadOptions = Unidades::query()
            ->orderBy('codigo')
            ->get(['id', 'codigo'])
            ->map(fn($u) => ['id' => $u->id, 'text' => $u->codigo])
            ->all();
        $this->semillaOptions = Semilla::query()
            ->orderBy('nombre_comun')
            ->get(['id', 'nombre_comun'])
            ->map(fn($s) => ['id' => $s->id, 'text' => $s->nombre_comun])
            ->all();
        $this->vegetalOptions = Vegetal::query()
            ->orderBy('nombre_comun')
            ->get(['id', 'nombre_comun'])
            ->map(fn($v) => ['id' => $v->id, 'text' => $v->nombre_comun])
            ->all();
        $this->insectoOptions = Insecto::query()
            ->orderBy('nombre_comun')
            ->get(['id', 'nombre_comun'])
            ->map(fn($i) => ['id' => $i->id, 'text' => $i->nombre_comun])
            ->all();
        $this->acaroOptions = Acaro::query()
            ->orderBy('nombre_comun')
            ->get(['id', 'nombre_comun'])
            ->map(fn($a) => ['id' => $a->id, 'text' => $a->nombre_comun])
            ->all();
    }

    private function enumToSelect(array $cases): array
    {
        $out = [];
        foreach ($cases as $e) {
            $value = $e->value;
            // Si el enum tiene ->label(), úsalo; si no, genera uno bonito
            $label = method_exists($e, 'label') ? $e->label() : ucfirst(str_replace('_', ' ', $value));
            $out[$value] = $label;
        }
        return $out;
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'cliente_id', 'codigo', 'fecha_muestreo', 'fecha_recepcion', 'tipo', 'estado', 'cantidad', 'unidad_id', 'observaciones', 'tamano_semilla', 'semilla_id', 'parte_vegetal', 'vegetal_id', 'insecto_id', 'acaro_id']);

        $this->tipo = 'semilla';
        $this->estado = 'recibida';
        $this->fecha_recepcion = now()->format('Y-m-d');
        $this->cantidad = null;
    }
}; ?>

{{-- VISTA --}}
<div class="space-y-6">
    {{-- Barra superior --}}
    <div class="flex flex-wrap items-center gap-3">
        <flux:input icon="magnifying-glass" placeholder="Buscar por código, cliente, tipo o estado…"
            wire:model.live.debounce.300ms="search" class="max-w-sm" />

        <div class="flex-1"></div>

        <flux:button variant="primary" icon="plus" wire:click="create">
            Nueva muestra
        </flux:button>
    </div>

    {{-- Tabla (Free) --}}
    <div
        class="rounded-2xl border p-4 md:p-6 shadow-sm bg-white dark:bg-neutral-900
                border-neutral-200 dark:border-neutral-800 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left border-b border-neutral-200 dark:border-neutral-800">
                    <th class="py-3 pr-3">Código</th>
                    <th class="py-3 pr-3">Cliente</th>
                    <th class="py-3 pr-3">Tipo</th>
                    <th class="py-3 pr-3">Estado</th>
                    <th class="py-3 pr-3">Recepción</th>
                    <th class="py-3 pr-0 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($muestras as $m)
                    <tr class="border-b border-neutral-100 dark:border-neutral-800/60">
                        <td class="py-2 pr-3 font-medium">{{ $m->codigo }}</td>
                        <td class="py-2 pr-3">
                            {{ trim(($m->cliente->nombre ?? '') . ' ' . ($m->cliente->apellido ?? '')) ?: '—' }}</td>
                        <td class="py-2 pr-3">
                            {{ method_exists($m->tipo, 'label') ? $m->tipo->label() : ucfirst($m->tipo->value ?? $m->tipo) }}
                        </td>
                        <td class="py-2 pr-3">
                            {{ method_exists($m->estado, 'label') ? $m->estado->label() : ucfirst(str_replace('_', ' ', $m->estado->value ?? $m->estado)) }}
                        </td>
                        <td class="py-2 pr-3">{{ optional($m->fecha_recepcion)->format('Y-m-d') }}</td>
                        <td class="py-2 pr-0 text-right space-x-2">
                            <flux:button size="sm" variant="subtle" icon="pencil-square"
                                wire:click="edit({{ $m->id }})">Editar</flux:button>
                            <flux:button size="sm" variant="danger" icon="trash"
                                wire:click="confirmDelete({{ $m->id }})">Eliminar</flux:button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-neutral-500">Sin resultados…</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pt-4">
            {{ $muestras->links() }}
        </div>
    </div>

    {{-- MODAL Crear/Editar Muestra --}}
    <flux:modal name="muestra-form" class="md:w-[48rem]">
        <div class="space-y-6">
            <flux:heading size="lg">{{ $editingId ? 'Editar muestra' : 'Nueva muestra' }}</flux:heading>

            <div class="grid md:grid-cols-2 gap-4">
                {{-- Cliente + Quick Create --}}
                <div class="space-y-2">
                    <label class="text-sm font-medium">Cliente</label>
                    <div class="flex gap-2">
                        <select wire:model="cliente_id"
                            class="w-full rounded-lg border px-3 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                            <option value="">— Selecciona —</option>
                            @foreach ($clienteOptions as $c)
                                <option value="{{ $c['id'] }}">{{ $c['text'] }}</option>
                            @endforeach
                        </select>
                        <flux:button variant="subtle" icon="plus" title="Nuevo cliente"
                            wire:click="openQuickCliente">Nuevo</flux:button>
                    </div>
                    @error('cliente_id')
                        <p class="text-red-600 text-xs">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Código --}}
                <flux:input label="Código" wire:model="codigo" placeholder="M-0001" />

                {{-- Fechas --}}
                <flux:input type="date" label="Fecha de muestreo" wire:model="fecha_muestreo" />
                <flux:input type="date" label="Fecha de recepción" wire:model="fecha_recepcion" />

                {{-- Tipo y Estado --}}
                <div>
                    <label class="text-sm font-medium">Tipo</label>
                    <select wire:model.live="tipo"
                        class="w-full rounded-lg border px-3 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                        @foreach ($tipoOptions as $val => $text)
                            <option value="{{ $val }}">{{ $text }}</option>
                        @endforeach
                    </select>
                    @error('tipo')
                        <p class="text-red-600 text-xs">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium">Estado</label>
                    <select wire:model="estado"
                        class="w-full rounded-lg border px-3 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                        @foreach ($estadoOptions as $val => $text)
                            <option value="{{ $val }}">{{ $text }}</option>
                        @endforeach
                    </select>
                    @error('estado')
                        <p class="text-red-600 text-xs">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Cantidad + Unidad --}}
                <flux:input type="number" step="0.01" label="Cantidad" wire:model="cantidad" placeholder="2.50" />
                <div>
                    <label class="text-sm font-medium">Unidad</label>
                    <select wire:model="unidad_id"
                        class="w-full rounded-lg border px-3 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                        <option value="">—</option>
                        @foreach ($unidadOptions as $u)
                            <option value="{{ $u['id'] }}">{{ $u['text'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Observaciones (full width) --}}
                <div class="md:col-span-2">
                    <flux:textarea label="Observaciones" wire:model="observaciones" placeholder="Notas adicionales…" />
                </div>
            </div>

            {{-- Campos condicionales por tipo --}}
            <div class="space-y-3">
                @if ($tipo === 'semilla')
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium">Tamaño de semilla</label>
                            <select wire:model="tamano_semilla"
                                class="w-full rounded-lg border px-3 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                                <option value="">—</option>
                                @foreach ($tamanoSemillaOptions as $val => $text)
                                    <option value="{{ $val }}">{{ $text }}</option>
                                @endforeach
                            </select>
                            @error('tamano_semilla')
                                <p class="text-red-600 text-xs">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium">Semilla</label>
                            <select wire:model="semilla_id"
                                class="w-full rounded-lg border px-3 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                                <option value="">— Selecciona —</option>
                                @foreach ($semillaOptions as $s)
                                    <option value="{{ $s['id'] }}">{{ $s['text'] }}</option>
                                @endforeach
                            </select>
                            @error('semilla_id')
                                <p class="text-red-600 text-xs">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                @elseif ($tipo === 'vegetal')
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium">Parte vegetal</label>
                            <select wire:model="parte_vegetal"
                                class="w-full rounded-lg border px-3 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                                <option value="">—</option>
                                @foreach ($parteVegetalOptions as $val => $text)
                                    <option value="{{ $val }}">{{ $text }}</option>
                                @endforeach
                            </select>
                            @error('parte_vegetal')
                                <p class="text-red-600 text-xs">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium">Vegetal</label>
                            <select wire:model="vegetal_id"
                                class="w-full rounded-lg border px-3 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                                <option value="">— Selecciona —</option>
                                @foreach ($vegetalOptions as $v)
                                    <option value="{{ $v['id'] }}">{{ $v['text'] }}</option>
                                @endforeach
                            </select>
                            @error('vegetal_id')
                                <p class="text-red-600 text-xs">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                @elseif ($tipo === 'insecto')
                    <div>
                        <label class="text-sm font-medium">Insecto</label>
                        <select wire:model="insecto_id"
                            class="w-full rounded-lg border px-3 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                            <option value="">— Selecciona —</option>
                            @foreach ($insectoOptions as $i)
                                <option value="{{ $i['id'] }}">{{ $i['text'] }}</option>
                            @endforeach
                        </select>
                        @error('insecto_id')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                @elseif ($tipo === 'acaro')
                    <div>
                        <label class="text-sm font-medium">Ácaro</label>
                        <select wire:model="acaro_id"
                            class="w-full rounded-lg border px-3 py-2 bg-white dark:bg-neutral-900 border-neutral-300 dark:border-neutral-700">
                            <option value="">— Selecciona —</option>
                            @foreach ($acaroOptions as $a)
                                <option value="{{ $a['id'] }}">{{ $a['text'] }}</option>
                            @endforeach
                        </select>
                        @error('acaro_id')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                @endif
            </div>

            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" icon="check" wire:click="save">Guardar</flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- MODAL Quick Create Cliente --}}
    <flux:modal name="cliente-form-quick" class="md:w-[34rem]">
        <div class="space-y-6">
            <flux:heading size="lg">Nuevo cliente</flux:heading>

            <div class="grid md:grid-cols-2 gap-4">
                <flux:input label="Nombre" wire:model="qc_nombre" required />
                <flux:input label="Apellido" wire:model="qc_apellido" />
            </div>

            {{-- NUEVO: selector tipo --}}
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Tipo</label>
                    <select
                        class="w-full rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-900 px-3 py-2"
                        wire:model="qc_tipo" required>
                        @foreach (\App\Enums\TipoCliente::cases() as $t)
                            <option value="{{ $t->value }}">{{ $t->label() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <flux:input label="Celular" wire:model="qc_cel" />
            <flux:input type="email" label="Email" wire:model="qc_email" />
            <flux:textarea label="Dirección" wire:model="qc_direccion" />

            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" icon="check" wire:click="saveQuickCliente">
                    Guardar y usar
                </flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- MODAL Confirmar borrado --}}
    <flux:modal name="confirm-delete" class="md:w-[28rem]">
        <div class="space-y-6">
            <flux:heading size="lg">Eliminar muestra</flux:heading>
            <p>¿Seguro que deseas eliminar esta muestra?</p>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" icon="trash" wire:click="delete">Eliminar</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
