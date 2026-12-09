<x-app-drawer
    id="menuCreateDrawer"
    title="Tambah Menu"
    subtitle="Tambahkan makanan atau minuman ke katalog."
    icon="fa fa-utensils"
    :open="$addPage"
    close-action="batal"
    size="lg">

    <form wire:submit.prevent class="app-form">
        @include('menu.form')
    </form>

    <x-slot:footer>
        <button type="button" class="btn btn-secondary" wire:click="batal">Batal</button>
        <button type="button" class="btn btn-primary" wire:click="store" wire:loading.attr="disabled" wire:target="store">
            <i class="fa fa-plus" aria-hidden="true" wire:loading.remove wire:target="store"></i>
            <span wire:loading.remove wire:target="store">Simpan Menu</span>
            <span wire:loading wire:target="store">Menyimpan...</span>
        </button>
    </x-slot:footer>
</x-app-drawer>
