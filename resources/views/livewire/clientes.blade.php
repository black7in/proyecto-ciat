<?php

use Livewire\Volt\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use App\Models\Cliente;
use App\Enums\TipoCliente;

new class extends Component {
    use WithPagination;

    public string $search = '';
    public ?int $editingId = null;

    // Campos del formulario
    public string $nombre = '';
    public ?string $apellido = '';
    public ?string $direccion = '';
    public ?string $cel = '';
    public ?string $email = '';
    public string $tipo = 'productor'; // NUEVO: valor por defecto

    // Control de confirmación de borrado
    public ?int $deletingId = null;

    protected function rules(): array
    {
        return [
            'nombre'    => ['required', 'string', 'min:2'],
            'apellido'  => ['nullable', 'string', 'min:2'],
            'direccion' => ['nullable', 'string', 'min:3'],
            'cel'       => ['nullable', 'string', 'max:30'],
            'email'     => ['nullable', 'email', 'max:255'],
            // NUEVO: validar contra el enum
            'tipo'      => ['required', Rule::in(array_column(TipoCliente::cases(), 'value'))],
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetForm();
        $this->modal('cliente-form')->show();
    }

    public function edit(int $id)
    {
        $c = Cliente::findOrFail($id);
        $this->editingId = $c->id;
        $this->nombre    = $c->nombre;
        $this->apellido  = $c->apellido;
        $this->direccion = $c->direccion;
        $this->cel       = $c->cel;
        $this->email     = $c->email;
        $this->tipo      = $c->tipo; // NUEVO

        $this->modal('cliente-form')->show();
    }

    public function save()
    {
        $data = $this->validate();

        if ($this->editingId) {
            Cliente::findOrFail($this->editingId)->update($data);
            $this->dispatch('notify', text: 'Cliente actualizado correctamente.', variant: 'success');
        } else {
            Cliente::create($data);
            $this->dispatch('notify', text: 'Cliente creado correctamente.', variant: 'success');
        }

        $this->modal('cliente-form')->close();
        $this->resetForm();
        $this->resetPage();
    }

    public function confirmDelete(int $id)
    {
        $this->deletingId = $id;
        $this->modal('confirm-delete')->show();
    }

    public function delete()
    {
        if ($this->deletingId) {
            Cliente::findOrFail($this->deletingId)->delete();
            $this->dispatch('notify', text: 'Cliente eliminado.', variant: 'success');
        }
        $this->modal('confirm-delete')->close();
        $this->deletingId = null;
        $this->resetPage();
    }

    public function with(): array
    {
        $clientes = Cliente::query()
            ->when($this->search, function ($q) {
                $s = trim($this->search);
                $q->where(function ($q) use ($s) {
                    $q->where('nombre', 'like', "%$s%")
                        ->orWhere('apellido', 'like', "%$s%")
                        ->orWhere('email', 'like', "%$s%")
                        ->orWhere('cel', 'like', "%$s%")
                        ->orWhere('tipo', 'like', "%$s%"); // NUEVO: buscar por tipo
                });
            })
            ->orderByDesc('id')
            ->paginate(10);

        return compact('clientes');
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'nombre', 'apellido', 'direccion', 'cel', 'email', 'tipo']);
        $this->apellido = $this->direccion = $this->cel = $this->email = '';
        $this->tipo = 'productor'; // NUEVO: reset por defecto
    }
};
?>
{{-- Vista --}}
<div>
    <div class="space-y-6">
        {{-- Barra superior --}}
        <div class="flex flex-wrap items-center gap-3">
            <flux:input icon="magnifying-glass" placeholder="Buscar por nombre, apellido, email, cel o tipo…"
                wire:model.live.debounce.300ms="search" class="max-w-sm" />

            <div class="flex-1"></div> {{-- Spacer free --}}

            <flux:button variant="primary" icon="plus" wire:click="create">
                Nuevo cliente
            </flux:button>
        </div>

        <div
            class="rounded-2xl border p-4 md:p-6 shadow-sm bg-white dark:bg-neutral-900
            border-neutral-200 dark:border-neutral-800 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left border-b border-neutral-200 dark:border-neutral-800">
                        <th class="py-3 pr-3">Nombre</th>
                        <th class="py-3 pr-3">Apellido</th>
                        <th class="py-3 pr-3">Tipo</th> {{-- NUEVO --}}
                        <th class="py-3 pr-3">Email</th>
                        <th class="py-3 pr-3">Cel</th>
                        <th class="py-3 pr-3">Dirección</th>
                        <th class="py-3 pr-0 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clientes as $c)
                        <tr class="border-b border-neutral-100 dark:border-neutral-800/60">
                            <td class="py-2 pr-3 font-medium">{{ $c->nombre }}</td>
                            <td class="py-2 pr-3">{{ $c->apellido }}</td>
                            <td class="py-2 pr-3 capitalize">
                                {{-- Mostrar etiqueta bonita si usas enum --}}
                                @php
                                    $label = method_exists(\App\Enums\TipoCliente::class, 'from')
                                        ? \App\Enums\TipoCliente::from($c->tipo)->label()
                                        : ucfirst($c->tipo);
                                @endphp
                                {{ $label }}
                            </td>
                            <td class="py-2 pr-3">{{ $c->email }}</td>
                            <td class="py-2 pr-3">{{ $c->cel }}</td>
                            <td class="py-2 pr-3">{{ $c->direccion }}</td>
                            <td class="py-2 pr-0 text-right space-x-2">
                                <flux:button size="sm" variant="subtle" icon="pencil-square"
                                    wire:click="edit({{ $c->id }})">Editar</flux:button>
                                <flux:button size="sm" variant="danger" icon="trash"
                                    wire:click="confirmDelete({{ $c->id }})">Eliminar</flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-neutral-500">Sin resultados…</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pt-4">
                {{ $clientes->links() }}
            </div>
        </div>

        {{-- MODAL Crear/Editar --}}
        <flux:modal name="cliente-form" class="md:w-[34rem]">
            <div class="space-y-6">
                <flux:heading size="lg">{{ $editingId ? 'Editar cliente' : 'Nuevo cliente' }}</flux:heading>

                <div class="grid sm:grid-cols-2 gap-4">
                    <flux:input label="Nombre" wire:model="nombre" required placeholder="María" />
                    <flux:input label="Apellido" wire:model="apellido" placeholder="Pérez" />
                </div>

                {{-- NUEVO: selector de tipo --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Tipo</label>
                        <select class="w-full rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-900 px-3 py-2"
                                wire:model="tipo" required>
                            @foreach (\App\Enums\TipoCliente::cases() as $t)
                                <option value="{{ $t->value }}">{{ $t->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <flux:input type="email" label="Email" wire:model="email" placeholder="maria@example.com" />
                <flux:input label="Cel" wire:model="cel" placeholder="700-12345" />
                <flux:textarea label="Dirección" wire:model="direccion" placeholder="Calle 123…" />

                <div class="flex gap-2">
                    <flux:spacer />
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancelar</flux:button>
                    </flux:modal.close>
                    <flux:button variant="primary" icon="check" wire:click="save">Guardar</flux:button>
                </div>
            </div>
        </flux:modal>

        {{-- MODAL Confirmar borrado --}}
        <flux:modal name="confirm-delete" class="md:w-[28rem]">
            <div class="space-y-6">
                <flux:heading size="lg">Eliminar cliente</flux:heading>
                <p>¿Seguro que deseas eliminar este cliente? Esta acción no se puede deshacer.</p>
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
</div>
