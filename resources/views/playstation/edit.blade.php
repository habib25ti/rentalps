<x-app-drawer
    id="playstationEditDrawer"
    title="Edit Playstation"
    subtitle="Kasir hanya dapat mengubah harga sewa dan fasilitas unit."
    icon="fa fa-pen"
    :open="$editPage"
    close-action="$set('editPage', false)"
    side="right"
    size="lg">

    <form wire:submit.prevent class="app-form">
        <div class="app-form-grid">
            <div class="app-form-field">
                <label class="form-label">Type</label>
                <input type="text" class="form-control" id="Type" value="{{ $Type }}" readonly disabled>
            </div>

            <div class="app-form-field">
                <label class="form-label">Serial Number</label>
                <input type="text" class="form-control" id="no_seri" value="{{ $no_seri }}" readonly disabled>
            </div>
        </div>

        <div class="app-form-field">
            <label class="form-label">Daftar Game</label>
            <input type="text" class="form-control" id="daftar_game" value="{{ $daftar_game }}" readonly disabled>
        </div>

        <div class="app-form-field">
            <label for="harga_sewa" class="form-label">Harga Sewa per Jam</label>
            <input type="number" min="0" class="form-control @error('harga_sewa') is-invalid @enderror"
                wire:model="harga_sewa" id="harga_sewa" aria-invalid="{{ $errors->has('harga_sewa') ? 'true' : 'false' }}">
            @error('harga_sewa')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="app-form-field">
            <label for="fasilitas" class="form-label">Fasilitas Unit</label>
            <input type="text" class="form-control @error('fasilitas') is-invalid @enderror" wire:model="fasilitas"
                id="fasilitas" placeholder="Contoh: Ruang AC, TV 50 Inch"
                aria-invalid="{{ $errors->has('fasilitas') ? 'true' : 'false' }}">
            @error('fasilitas')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="btn btn-secondary" wire:click="$set('editPage', false)">Batal</button>
        <button type="button" class="btn btn-primary" wire:click="update" wire:loading.attr="disabled"
            wire:target="update">
            <i class="fa fa-check" aria-hidden="true" wire:loading.remove wire:target="update"></i>
            <span wire:loading.remove wire:target="update">Perbarui</span>
            <span wire:loading wire:target="update">Menyimpan...</span>
        </button>
    </x-slot:footer>
</x-app-drawer>
