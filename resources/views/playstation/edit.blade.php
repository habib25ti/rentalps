<x-app-popover
    id="playstationEditPopover"
    title="Edit Playstation"
    subtitle="Perbarui detail unit tanpa meninggalkan daftar."
    icon="fa fa-pen"
    :open="$editPage"
    close-action="$set('editPage', false)"
    anchor="ps-image-{{ $id }}"
    :width="420">

    <form wire:submit.prevent class="app-form">
        <div class="app-form-field">
            <label for="Type" class="form-label">Type</label>
            <input type="text" class="form-control" wire:model="Type" id="Type" value="{{ old('Type') }}">
            @error('Type')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="app-form-field">
            <label for="no_seri" class="form-label">Serial Number</label>
            <input type="text" class="form-control" wire:model="no_seri" id="no_seri" value="{{ old('no_seri') }}">
            @error('no_seri')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="app-form-field">
            <label for="foto" class="form-label">Foto Playstation</label>
            <input type="file" class="form-control" wire:model="foto" id="foto" accept="image/*">
            @error('foto')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
            <div class="form-text" wire:loading wire:target="foto">Mengunggah foto...</div>
            @if ($foto)
                <div class="app-upload-preview">
                    <img src="{{ $foto->temporaryUrl() }}" alt="Pratinjau foto baru">
                </div>
            @else
                <div class="form-text">Pilih foto baru jika ingin mengganti foto unit.</div>
            @endif
        </div>

        <div class="app-form-field">
            <label for="harga_sewa" class="form-label">Harga Sewa per Jam</label>
            <input type="number" min="0" class="form-control" wire:model="harga_sewa" id="harga_sewa"
                value="{{ old('harga_sewa') }}">
            @error('harga_sewa')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="app-form-field">
            <label for="fasilitas" class="form-label">Fasilitas Unit</label>
            <input type="text" class="form-control" wire:model="fasilitas" id="fasilitas"
                placeholder="Contoh: Ruang AC, TV 50 Inch">
            @error('fasilitas')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="app-form-field">
            <label for="daftar_game" class="form-label">Daftar Game</label>
            <input type="text" class="form-control" wire:model="daftar_game" id="daftar_game"
                placeholder="Contoh: FC26, eFootball, Tekken 8">
            @error('daftar_game')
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
</x-app-popover>
