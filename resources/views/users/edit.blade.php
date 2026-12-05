<x-app-drawer
    id="userEditDrawer"
    title="Edit User"
    :subtitle="$name ? 'Perbarui data akun ' . $name . '.' : 'Perbarui data akun.'"
    icon="fa fa-user-edit"
    :open="$editPage"
    close-action="$set('editPage', false)"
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
            <label for="status" class="form-label">Status</label>
            <select id="status" class="form-select @error('status') is-invalid @enderror" wire:model="status"
                aria-invalid="{{ $errors->has('status') ? 'true' : 'false' }}">
                <option value="">-- Pilih status --</option>
                <option value="0">Belum aktif</option>
                <option value="1">Aktif</option>
            </select>
            @error('status')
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
            <div class="form-text">Kosongkan jika tidak ingin mengganti password.</div>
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
        <button type="button" class="btn btn-secondary" wire:click="$set('editPage', false)">Batal</button>
        <button type="button" class="btn btn-primary" wire:click="update" wire:loading.attr="disabled" wire:target="update">
            <i class="fa fa-check" aria-hidden="true" wire:loading.remove wire:target="update"></i>
            <span wire:loading.remove wire:target="update">Perbarui User</span>
            <span wire:loading wire:target="update">Menyimpan...</span>
        </button>
    </x-slot:footer>
</x-app-drawer>
