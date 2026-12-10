<div class="container-fluid pt-4 px-4">
    <div class="app-page-head">
        <div>
            <span class="app-kicker">{{ auth()->user()->role === 'kasir' ? '' : '' }}</span>
            <h1 class="mt-2 mb-0" data-no-split>{{ auth()->user()->role === 'kasir' ? 'Playstation' : 'Unit Playstation' }}</h1>
            <p class="app-page-desc">
                {{ auth()->user()->role === 'kasir'
                    ? 'Kelola unit, harga sewa, dan foto Playstation.'
                    : 'Pilih unit PlayStation yang tersedia, lalu booking jadwal mainmu langsung dari sini.' }}
            </p>
        </div>
        @if (auth()->user()->role === 'kasir')
            <button wire:click="create" class="btn btn-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> Tambah Playstation
            </button>
        @endif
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

    @if (auth()->user()->role === 'kasir')
        <div class="app-panel" wire:loading.class="is-loading"
            wire:loading.attr="aria-busy"
            wire:target="gotoPage,nextPage,previousPage,setPage">
            <x-table-skeleton :rows="5" :columns="6" />
            <div class="table-responsive app-table-wrap">
                <table class="table app-table">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Type</th>
                            <th scope="col">Serial Number</th>
                            <th scope="col">Harga / Jam</th>
                            <th scope="col">Foto</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($playstation as $data)
                            <tr wire:key="ps-{{ $data->id }}">
                                <th scope="row" data-label="No">{{ $playstation->firstItem() + $loop->index }}</th>
                                <td data-label="Type"><span class="app-cell-strong">{{ $data->Type }}</span></td>
                                <td data-label="Serial Number">{{ $data->no_seri }}</td>
                                <td data-label="Harga / Jam"><span class="app-cell-strong">@rupiah($data->harga_sewa)</span></td>
                                <td data-label="Foto">
                                    <div class="app-thumb">
                                        @if ($data->foto)
                                            <img src="{{ asset('storage/playstation/' . $data->foto) }}" alt="{{ $data->Type }}">
                                        @else
                                            <span class="app-thumb-empty"><i class="fa fa-image" aria-hidden="true"></i></span>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="Aksi" class="text-end">
                                    <div class="app-row-actions">
                                        <button class="btn btn-secondary btn-sm"
                                            wire:click="edit({{ $data->id }})"
                                            aria-label="Edit unit {{ $data->Type }}">
                                            <i class="fa fa-pen" aria-hidden="true"></i> Edit
                                        </button>
                                        <a class="btn btn-secondary btn-sm" target="_blank"
                                            href="{{ route('unit.extend', $data->id) }}">
                                            <i class="fa fa-link" aria-hidden="true"></i> Link Extend
                                        </a>
                                        <button class="btn btn-danger btn-sm"
                                            wire:click="destroy({{ $data->id }})"
                                            wire:confirm="Hapus unit {{ $data->Type }}?">
                                            <i class="fa fa-trash" aria-hidden="true"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="app-empty">
                                        <span class="app-empty-icon"><i class="fa fa-gamepad" aria-hidden="true"></i></span>
                                        <strong>Belum ada unit Playstation</strong>
                                        <span>Tambahkan unit pertama untuk mulai menerima booking.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="app-table-foot">
                <span class="app-table-count">
                    Menampilkan {{ $playstation->firstItem() ?? 0 }}–{{ $playstation->lastItem() ?? 0 }} dari {{ $playstation->total() }} unit
                </span>
                {{ $playstation->links() }}
            </div>
        </div>

        @if ($addPage)
            @include('playstation.create')
        @endif
        @if ($editPage)
            @include('playstation.edit')
        @endif
    @else
        <div class="row g-4">
            @forelse ($playstation as $data)
                @php($terisi = in_array($data->id, $terisiSekarang, true))
                <div class="col-md-6 col-xl-4 d-flex align-items-stretch" wire:key="ps-{{ $data->id }}">
                    <div class="card w-100">
                        <div style="position: relative;">
                            <span class="badge {{ $terisi ? 'bg-secondary' : 'bg-success' }}"
                                style="position: absolute; top: 10px; right: 10px; z-index: 1;">
                                {{ $terisi ? 'Sedang Dipakai' : 'Tersedia' }}
                            </span>
                            @if ($data->foto)
                                <img src="{{ asset('storage/playstation/' . $data->foto) }}" class="card-img-top"
                                    style="object-fit: cover; height: 200px;" alt="{{ $data->Type }}-{{ $data->no_seri }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center bg-dark text-white"
                                    style="height: 200px;">
                                    <i class="fa fa-gamepad fa-3x" aria-hidden="true"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h2 class="h5 card-title mb-1">{{ $data->Type }}</h2>
                            <p class="text-muted small mb-3">Unit {{ $data->no_seri }}</p>

                            <div class="unit-spec flex-grow-1">
                                @if ($data->fasilitas)
                                    <span class="unit-spec-label">Fasilitas</span>
                                    <div class="unit-spec-tags">
                                        @foreach (array_filter(array_map('trim', explode(',', $data->fasilitas))) as $f)
                                            <span class="unit-spec-tag">{{ $f }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="unit-spec-price">
                                    <span>Tarif</span>
                                    <strong>@rupiah($data->harga_sewa) <small>/ jam</small></strong>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="button" wire:click="bukaBooking({{ $data->id }})"
                                    class="btn btn-primary w-100" @disabled($terisi)>
                                    <i class="fa fa-calendar-check" aria-hidden="true"></i>
                                    {{ $terisi ? 'Sedang Dipakai' : 'Booking Sekarang' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="app-empty">
                        <span class="app-empty-icon"><i class="fa fa-gamepad" aria-hidden="true"></i></span>
                        <strong>Belum ada unit Playstation</strong>
                        <span>Unit akan tampil di sini setelah kasir menambahkannya.</span>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="app-table-foot mt-3">
            <span class="app-table-count">
                Menampilkan {{ $playstation->firstItem() ?? 0 }}–{{ $playstation->lastItem() ?? 0 }} dari {{ $playstation->total() }} unit
            </span>
            {{ $playstation->links() }}
        </div>
    @endif
</div>
