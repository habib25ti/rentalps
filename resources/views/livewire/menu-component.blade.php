<div class="container-fluid pt-4 px-4">
    <div class="app-page-head">
        <div>
            <span class="app-kicker">Operasional</span>
            <h1 class="mt-2 mb-0" data-no-split>Data Menu</h1>
            <p class="app-page-desc">Kelola makanan dan minuman, stok, serta status ketersediaannya.</p>
        </div>
        <button wire:click="create" class="btn btn-primary">
            <i class="fa fa-plus" aria-hidden="true"></i> Tambah Menu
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
        <x-table-skeleton :rows="5" :columns="9" />
        <div class="table-responsive app-table-wrap">
            <table class="table app-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Foto</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menu as $data)
                        <tr wire:key="menu-{{ $data->id }}">
                            <th scope="row" data-label="No">{{ $menu->firstItem() + $loop->index }}</th>
                            <td data-label="Foto">
                                <div class="app-thumb" data-anchor-target="menu-image-{{ $data->id }}">
                                    @if ($data->foto)
                                        <img src="{{ asset('storage/menu/' . $data->foto) }}" alt="{{ $data->nama }}">
                                    @else
                                        <span class="app-thumb-empty"><i class="fa fa-image" aria-hidden="true"></i></span>
                                    @endif
                                    <button type="button" class="app-thumb-edit"
                                        wire:click="edit({{ $data->id }})"
                                        aria-label="Edit menu {{ $data->nama }}">
                                        <i class="fa fa-pen" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </td>
                            <td data-label="Nama"><span class="app-cell-strong">{{ $data->nama }}</span></td>
                            <td data-label="Kategori"><span class="app-chip">{{ ucfirst($data->kategori) }}</span></td>
                            <td data-label="Deskripsi"><span class="app-cell-clamp">{{ $data->deskripsi ?: '-' }}</span></td>
                            <td data-label="Harga"><span class="app-cell-strong">@rupiah($data->harga)</span></td>
                            <td data-label="Stok">{{ $data->stok }}</td>
                            <td data-label="Status">
                                @if ($data->status)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Tersedia</span>
                                @endif
                            </td>
                            <td data-label="Aksi" class="text-end">
                                <div class="app-row-actions">
                                    <button class="btn btn-danger btn-sm"
                                        wire:click="destroy({{ $data->id }})"
                                        wire:confirm="Hapus menu {{ $data->nama }}?">
                                        <i class="fa fa-trash" aria-hidden="true"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="app-empty">
                                    <span class="app-empty-icon"><i class="fa fa-utensils" aria-hidden="true"></i></span>
                                    <strong>Belum ada menu</strong>
                                    <span>Tambahkan makanan atau minuman untuk mulai berjualan.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="app-table-foot">
            <span class="app-table-count">
                Menampilkan {{ $menu->firstItem() ?? 0 }}–{{ $menu->lastItem() ?? 0 }} dari {{ $menu->total() }} menu
            </span>
            {{ $menu->links() }}
        </div>
    </div>

    @if ($addPage)
        @include('menu.create')
    @endif
    @if ($editPage)
        @include('menu.edit')
    @endif
</div>
