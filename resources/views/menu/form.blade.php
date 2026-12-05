<div class="app-form-field">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" class="form-control @error('nama') is-invalid @enderror" wire:model="nama" id="nama"
        aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}">
    @error('nama')
        <div class="app-form-error">{{ $message }}</div>
    @enderror
</div>

<div class="app-form-field">
    <label for="kategori" class="form-label">Kategori</label>
    <select id="kategori" class="form-select @error('kategori') is-invalid @enderror" wire:model="kategori"
        aria-invalid="{{ $errors->has('kategori') ? 'true' : 'false' }}">
        <option value="">-- Pilih kategori --</option>
        <option value="makanan">Makanan</option>
        <option value="minuman">Minuman</option>
    </select>
    @error('kategori')
        <div class="app-form-error">{{ $message }}</div>
    @enderror
</div>

<div class="app-form-field">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea class="form-control @error('deskripsi') is-invalid @enderror" rows="3" wire:model="deskripsi"
        id="deskripsi" aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}"></textarea>
    @error('deskripsi')
        <div class="app-form-error">{{ $message }}</div>
    @enderror
</div>

<div class="app-form-field">
    <label for="foto" class="form-label">Foto Menu</label>
    <input type="file" class="form-control @error('foto') is-invalid @enderror" wire:model="foto" id="foto"
        accept="image/*" aria-invalid="{{ $errors->has('foto') ? 'true' : 'false' }}">
    @error('foto')
        <div class="app-form-error">{{ $message }}</div>
    @enderror
    <div wire:loading wire:target="foto" class="form-text">Mengunggah foto...</div>
    @if ($foto)
        <div class="app-upload-preview">
            <img src="{{ $foto->temporaryUrl() }}" alt="Pratinjau foto">
        </div>
    @elseif ($fotoLama)
        <div class="app-upload-preview">
            <img src="{{ asset('storage/menu/' . $fotoLama) }}" alt="Foto saat ini">
        </div>
        <div class="form-text">Kosongkan jika tidak ingin mengganti foto.</div>
    @endif
</div>

<div class="app-form-grid app-form-grid--3">
    <div class="app-form-field">
        <label for="harga" class="form-label">Harga</label>
        <input type="number" min="0" class="form-control @error('harga') is-invalid @enderror" wire:model="harga"
            id="harga" aria-invalid="{{ $errors->has('harga') ? 'true' : 'false' }}">
        @error('harga')
            <div class="app-form-error">{{ $message }}</div>
        @enderror
    </div>
    <div class="app-form-field">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" min="0" class="form-control @error('stok') is-invalid @enderror" wire:model="stok"
            id="stok" aria-invalid="{{ $errors->has('stok') ? 'true' : 'false' }}">
        @error('stok')
            <div class="app-form-error">{{ $message }}</div>
        @enderror
    </div>
    <div class="app-form-field">
        <label for="status" class="form-label">Status</label>
        <select id="status" class="form-select @error('status') is-invalid @enderror" wire:model="status"
            aria-invalid="{{ $errors->has('status') ? 'true' : 'false' }}">
            <option value="1">Tersedia</option>
            <option value="0">Tidak Tersedia</option>
        </select>
        @error('status')
            <div class="app-form-error">{{ $message }}</div>
        @enderror
    </div>
</div>
