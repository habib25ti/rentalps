<div class="container-fluid pt-4 px-4">
    <div class="app-page-head">
        <div>
            <span class="app-kicker">Administrasi</span>
            <h1 class="mt-2 mb-0" data-no-split>Data User</h1>
            <p class="app-page-desc">Kelola akun kasir dan pelanggan yang bisa mengakses sistem.</p>
        </div>
        <button wire:click="create" class="btn btn-primary">
            <i class="fa fa-plus" aria-hidden="true"></i> Tambah User
        </button>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success app-flash" role="status">
            <i class="fa fa-check-circle" aria-hidden="true"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger app-flash" role="alert">
            <i class="fa fa-exclamation-circle" aria-hidden="true"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="app-panel" wire:loading.class="is-loading"
        wire:loading.attr="aria-busy"
        wire:target="gotoPage,nextPage,previousPage,setPage">
        <x-table-skeleton :rows="5" :columns="8" />
        <div class="table-responsive app-table-wrap">
            <table class="table app-table">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">No Telp</th>
                        <th scope="col">Status</th>
                        <th scope="col">Role</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($user as $data)
                        <tr wire:key="user-{{ $data->id }}">
                            <th scope="row" data-label="No">{{ $user->firstItem() + $loop->index }}</th>
                            <td data-label="Nama"><span class="app-cell-strong">{{ $data->name }}</span></td>
                            <td data-label="Email">{{ $data->email }}</td>
                            <td data-label="Alamat">{{ $data->alamat ?: '-' }}</td>
                            <td data-label="No Telp">{{ $data->no_telp ?: '-' }}</td>
                            <td data-label="Status">
                                @if ($data->status == 1)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">NonAktif</span>
                                @endif
                            </td>
                            <td data-label="Role"><span class="app-chip">{{ $data->role }}</span></td>
                            <td data-label="Aksi" class="text-end">
                                <div class="app-row-actions">
                                    <button class="btn btn-info btn-sm" wire:click="edit({{ $data->id }})">
                                        <i class="fa fa-pen" aria-hidden="true"></i> Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm"
                                        wire:click="destroy({{ $data->id }})"
                                        wire:confirm="Hapus user {{ $data->name }}?">
                                        <i class="fa fa-trash" aria-hidden="true"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="app-empty">
                                    <span class="app-empty-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
                                    <strong>Belum ada user</strong>
                                    <span>Tambahkan akun kasir atau pelanggan untuk mulai mengelola akses.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="app-table-foot">
            <span class="app-table-count">
                Menampilkan {{ $user->firstItem() ?? 0 }}–{{ $user->lastItem() ?? 0 }} dari {{ $user->total() }} user
            </span>
            {{ $user->links() }}
        </div>
    </div>

    @if ($addPage)
        @include('users.create')
    @endif
    @if ($editPage)
        @include('users.edit')
    @endif
</div>
