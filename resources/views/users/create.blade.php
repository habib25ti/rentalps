<x-app-drawer
    id="userCreateDrawer"
    title="Tambah User"
    subtitle="Buat akun kasir atau pelanggan baru."
    icon="fa fa-user-plus"
    :open="$addPage"
    close-action="$set('addPage', false)"
    size="md">

    <form wire:submit.prevent class="app-form">
        <div class="app-form-field">
            <label for="name" class="form-label">Nama</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name"
                id="name" value="{{ old('name') }}" autocomplete="name"
                aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}">
            @error('name')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="app-form-field">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model="email"
                id="email" value="{{ old('email') }}" autocomplete="email"
                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
            @error('email')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="app-form-field">
            <label for="alamat" class="form-label">Alamat</label>
            <input type="text" class="form-control @error('alamat') is-invalid @enderror" wire:model="alamat"
                id="alamat" value="{{ old('alamat') }}" autocomplete="street-address"
                aria-invalid="{{ $errors->has('alamat') ? 'true' : 'false' }}">
            @error('alamat')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="app-form-field">
            <label for="no_telp" class="form-label">No Telp</label>
            <input type="tel" class="form-control @error('no_telp') is-invalid @enderror" wire:model="no_telp"
                id="no_telp" value="{{ old('no_telp') }}" autocomplete="tel"
                aria-invalid="{{ $errors->has('no_telp') ? 'true' : 'false' }}">
            @error('no_telp')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="app-form-field">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" wire:model="password"
                id="password" autocomplete="new-password"
                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
            @error('password')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="app-form-field">
            <label for="role" class="form-label">Role</label>
            <select id="role" class="form-select @error('role') is-invalid @enderror" wire:model="role"
                aria-invalid="{{ $errors->has('role') ? 'true' : 'false' }}">
                <option value="">-- Pilih role --</option>
                <option value="kasir">Kasir</option>
                <option value="pelanggan">Pelanggan</option>
            </select>
            @error('role')
                <div class="app-form-error">{{ $message }}</div>
            @enderror
        </div>
    </form>

    <x-slot:footer>
        <button type="button" class="btn btn-secondary" wire:click="$set('addPage', false)">Batal</button>
        <button type="button" class="btn btn-primary" wire:click="store" wire:loading.attr="disabled" wire:target="store">
            <i class="fa fa-plus" aria-hidden="true" wire:loading.remove wire:target="store"></i>
            <span wire:loading.remove wire:target="store">Simpan User</span>
            <span wire:loading wire:target="store">Menyimpan...</span>
        </button>
    </x-slot:footer>
</x-app-drawer>
