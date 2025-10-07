<?php

use App\Models\Vegetal;
use Livewire\WithPagination;
use Livewire\Volt\Component;

new class extends Component {
    use WithPagination;

    public string $search = '';
    public ?int $editingId = null;

    public string $nombre_comun = '';
    public string $nombre_cientifico = '';
    public string $familia = '';

    public ?int $deletingId = null;

    protected function rules(): array
    {
        return [
            'nombre_comun' => ['required', 'string', 'min:2'],
            'nombre_cientifico' => ['required', 'string', 'min:2'],
            'familia' => ['required', 'string', 'min:2'],
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->resetForm();
        $this->modal('vegetal-form')->show();
    }

    public function edit(int $id)
    {
        $v = Vegetal::findOrFail($id);
        $this->editingId = $v->id;
        $this->nombre_comun = $v->nombre_comun;
        $this->nombre_cientifico = $v->nombre_cientifico;
        $this->familia = $v->familia;

        $this->modal('vegetal-form')->show();
    }

    public function save()
    {
        $data = $this->validate();

        if ($this->editingId) {
            Vegetal::findOrFail($this->editingId)->update($data);
            $this->dispatch('notify', text: 'Vegetal actualizado correctamente.', variant: 'success');
        } else {
            Vegetal::create($data);
            $this->dispatch('notify', text: 'Vegetal creado correctamente.', variant: 'success');
        }

        $this->modal('vegetal-form')->close();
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
            Vegetal::findOrFail($this->deletingId)->delete();
            $this->dispatch('notify', text: 'Vegetal eliminado.', variant: 'success');
        }
        $this->modal('confirm-delete')->close();
        $this->deletingId = null;
        $this->resetPage();
    }

    public function with(): array
    {
        $vegetales = Vegetal::query()
            ->when(
                $this->search,
                fn($q) => $q
                    ->where('nombre_comun', 'like', "%{$this->search}%")
                    ->orWhere('nombre_cientifico', 'like', "%{$this->search}%")
                    ->orWhere('familia', 'like', "%{$this->search}%"),
            )
            ->orderBy('nombre_comun')
            ->paginate(10);

        return compact('vegetales');
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'nombre_comun', 'nombre_cientifico', 'familia']);
    }
}; ?>
{{-- Vista --}}
<div class="space-y-6">
    {{-- Barra superior --}}
    <div class="flex flex-wrap items-center gap-3">
        <flux:input icon="magnifying-glass" placeholder="Buscar por nombre común, científico o familia…"
            wire:model.live.debounce.300ms="search" class="max-w-sm" />

        <div class="flex-1"></div>

        <flux:button variant="primary" icon="plus" wire:click="create">
            Nuevo vegetal
        </flux:button>
    </div>

    {{-- Contenedor tabla (Free, sin Flux Pro) --}}
    <div
        class="rounded-2xl border p-4 md:p-6 shadow-sm bg-white dark:bg-neutral-900
                border-neutral-200 dark:border-neutral-800 overflow-x-auto">

        <table class="w-full text-sm">
            <thead>
                <tr class="text-left border-b border-neutral-200 dark:border-neutral-800">
                    <th class="py-3 pr-3">Nombre común</th>
                    <th class="py-3 pr-3">Nombre científico</th>
                    <th class="py-3 pr-3">Familia</th>
                    <th class="py-3 pr-0 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($vegetales as $v)
                    <tr class="border-b border-neutral-100 dark:border-neutral-800/60">
                        <td class="py-2 pr-3 font-medium">{{ $v->nombre_comun }}</td>
                        <td class="py-2 pr-3">{{ $v->nombre_cientifico }}</td>
                        <td class="py-2 pr-3">{{ $v->familia }}</td>
                        <td class="py-2 pr-0 text-right space-x-2">
                            <flux:button size="sm" variant="subtle" icon="pencil-square"
                                wire:click="edit({{ $v->id }})">Editar</flux:button>
                            <flux:button size="sm" variant="danger" icon="trash"
                                wire:click="confirmDelete({{ $v->id }})">Eliminar</flux:button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-neutral-500">Sin resultados…</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pt-4">
            {{ $vegetales->links() }}
        </div>
    </div>

    {{-- MODAL Crear/Editar --}}
    <flux:modal name="vegetal-form" class="md:w-[34rem]">
        <div class="space-y-6">
            <flux:heading size="lg">{{ $editingId ? 'Editar vegetal' : 'Nuevo vegetal' }}</flux:heading>

            <flux:input label="Nombre común" wire:model="nombre_comun" placeholder="Tomate" required />
            <flux:input label="Nombre científico" wire:model="nombre_cientifico" placeholder="Solanum lycopersicum"
                required />
            <flux:input label="Familia" wire:model="familia" placeholder="Solanaceae" required />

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
            <flux:heading size="lg">Eliminar vegetal</flux:heading>
            <p>¿Seguro que deseas eliminar este vegetal?</p>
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
