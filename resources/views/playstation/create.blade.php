<x-app-drawer
    id="playstationCreateDrawer"
    title="Tambah Playstation"
    subtitle="Daftarkan unit baru beserta foto dan harga sewanya."
    icon="fa fa-gamepad"
    :open="$addPage"
    close-action="$set('addPage', false)"
    size="lg">

    <form wire:submit.prevent class="app-form">
        <div class="app-form-grid">
            <div class="app-form-field">
                <label for="Type" class="form-label">Type</label>
                <select class="form-select @error('Type') is-invalid @enderror" wire:model="Type" id="Type"
                    aria-invalid="{{ $errors->has('Type') ? 'true' : 'false' }}">
                    <option value="">-- Pilih type --</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
                @error('Type')
                    <div class="app-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="app-form-field">
                <label for="no_seri" class="form-label">Serial Number</label>
                <input type="text" class="form-control @error('no_seri') is-invalid @enderror" wire:model="no_seri"
                    id="no_seri" value="{{ old('no_seri') }}" placeholder="Nomor seri unit"
                    aria-invalid="{{ $errors->has('no_seri') ? 'true' : 'false' }}">
                @error('no_seri')
                    <div class="app-form-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="app-form-field">
            <label for="foto" class="form-label">Foto Playstation</label>
            <input type="file" class="form-control @error('foto') is-invalid @enderror" wire:model="foto"
                id="foto" accept="image/*" aria-invalid="{{ $errors->has('foto') ? 'true' : 'false' }}">
            @error('foto')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
            <div class="form-text" wire:loading wire:target="foto">Mengunggah foto...</div>
            @if ($foto)
                <div class="app-upload-preview">
                    <img src="{{ $foto->temporaryUrl() }}" alt="Pratinjau foto">
                </div>
            @endif
        </div>

        <div class="app-form-field">
            <label for="harga_sewa" class="form-label">Harga Sewa per Jam</label>
            <input type="number" min="0" class="form-control @error('harga_sewa') is-invalid @enderror"
                wire:model="harga_sewa" id="harga_sewa" value="{{ old('harga_sewa') }}" placeholder="Contoh: 15000"
                aria-invalid="{{ $errors->has('harga_sewa') ? 'true' : 'false' }}">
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

        <div class="app-form-field">
            <label for="daftar_game" class="form-label">Daftar Game</label>
            <input type="text" class="form-control @error('daftar_game') is-invalid @enderror" wire:model="daftar_game"
                id="daftar_game" placeholder="Contoh: FC26, eFootball, Tekken 8"
                aria-invalid="{{ $errors->has('daftar_game') ? 'true' : 'false' }}">
            @error('daftar_game')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="btn btn-secondary" wire:click="$set('addPage', false)">Batal</button>
        <button type="button" class="btn btn-primary" wire:click="store" wire:loading.attr="disabled" wire:target="store">
            <i class="fa fa-plus" aria-hidden="true" wire:loading.remove wire:target="store"></i>
            <span wire:loading.remove wire:target="store">Simpan Unit</span>
            <span wire:loading wire:target="store">Menyimpan...</span>
        </button>
    </x-slot:footer>
</x-app-drawer>
