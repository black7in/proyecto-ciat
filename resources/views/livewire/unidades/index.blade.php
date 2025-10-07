<?php

use App\Models\Unidades;
use Livewire\WithPagination;
use Livewire\Volt\Component;

new class extends Component {
    use WithPagination;

    public string $search = '';
    public ?int $editingId = null;

    public string $codigo = '';
    public string $nombre = '';

    public ?int $deletingId = null;

    protected function rules(): array
    {
        return [
            'codigo' => ['required', 'string', 'max:10', 'unique:unidades,codigo,' . $this->editingId],
            'nombre' => ['required', 'string', 'min:2'],
        ];
    }

    public function updatingSearch() { $this->resetPage(); }

    public function create()
    {
        $this->resetForm();
        $this->modal('unidad-form')->show();
    }

    public function edit(int $id)
    {
        $u = Unidades::findOrFail($id);
        $this->editingId = $u->id;
        $this->codigo = $u->codigo;
        $this->nombre = $u->nombre;

        $this->modal('unidad-form')->show();
    }

    public function save()
    {
        $data = $this->validate();

        if ($this->editingId) {
            Unidades::findOrFail($this->editingId)->update($data);
            $this->dispatch('notify', text: 'Unidad actualizada correctamente.', variant: 'success');
        } else {
            Unidades::create($data);
            $this->dispatch('notify', text: 'Unidad creada correctamente.', variant: 'success');
        }

        $this->modal('unidad-form')->close();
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
            Unidades::findOrFail($this->deletingId)->delete();
            $this->dispatch('notify', text: 'Unidad eliminada.', variant: 'success');
        }
        $this->modal('confirm-delete')->close();
        $this->deletingId = null;
        $this->resetPage();
    }

    public function with(): array
    {
        $unidades = Unidades::query()
            ->when($this->search, fn($q) => $q->where('codigo', 'like', "%{$this->search}%")
                                              ->orWhere('nombre', 'like', "%{$this->search}%"))
            ->orderBy('codigo')
            ->paginate(10);

        return compact('unidades');
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'codigo', 'nombre']);
    }
}; ?>
{{-- Vista --}}
<div class="space-y-6">
    {{-- Barra superior --}}
    <div class="flex flex-wrap items-center gap-3">
        <flux:input
            icon="magnifying-glass"
            placeholder="Buscar por código o nombre…"
            wire:model.live.debounce.300ms="search"
            class="max-w-sm"
        />

        <div class="flex-1"></div>

        <flux:button variant="primary" icon="plus" wire:click="create">
            Nueva unidad
        </flux:button>
    </div>

    {{-- Contenedor tabla --}}
    <div class="rounded-2xl border p-4 md:p-6 shadow-sm bg-white dark:bg-neutral-900
                border-neutral-200 dark:border-neutral-800 overflow-x-auto">

        <table class="w-full text-sm">
            <thead>
                <tr class="text-left border-b border-neutral-200 dark:border-neutral-800">
                    <th class="py-3 pr-3">Código</th>
                    <th class="py-3 pr-3">Nombre</th>
                    <th class="py-3 pr-0 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($unidades as $u)
                    <tr class="border-b border-neutral-100 dark:border-neutral-800/60">
                        <td class="py-2 pr-3 font-medium">{{ $u->codigo }}</td>
                        <td class="py-2 pr-3">{{ $u->nombre }}</td>
                        <td class="py-2 pr-0 text-right space-x-2">
                            <flux:button size="sm" variant="subtle" icon="pencil-square"
                                wire:click="edit({{ $u->id }})">Editar</flux:button>
                            <flux:button size="sm" variant="danger" icon="trash"
                                wire:click="confirmDelete({{ $u->id }})">Eliminar</flux:button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-6 text-center text-neutral-500">Sin resultados…</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pt-4">
            {{ $unidades->links() }}
        </div>
    </div>

    {{-- MODAL Crear/Editar --}}
    <flux:modal name="unidad-form" class="md:w-[28rem]">
        <div class="space-y-6">
            <flux:heading size="lg">{{ $editingId ? 'Editar unidad' : 'Nueva unidad' }}</flux:heading>

            <flux:input label="Código" wire:model="codigo" placeholder="kg" required />
            <flux:input label="Nombre" wire:model="nombre" placeholder="Kilogramos" required />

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
            <flux:heading size="lg">Eliminar unidad</flux:heading>
            <p>¿Seguro que deseas eliminar esta unidad de medida?</p>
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
