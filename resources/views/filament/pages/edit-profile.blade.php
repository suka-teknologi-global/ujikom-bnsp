<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div style="display: flex; justify-content: end; margin-top: 10px">
            <x-filament::button type="submit" size="md">
                Simpan Profil
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
