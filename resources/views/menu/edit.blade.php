<x-app-drawer
    id="menuEditDrawer"
    title="Edit Menu"
    subtitle="Ubah detail menu tanpa meninggalkan daftar."
    icon="fa fa-pen"
    :open="$editPage"
    close-action="batal"
    side="right"
    size="lg">

    <form wire:submit.prevent class="app-form">
        @include('menu.form')
    </form>

    <x-slot:footer>
        <button type="button" class="btn btn-secondary" wire:click="batal">Batal</button>
        <button type="button" class="btn btn-primary" wire:click="update" wire:loading.attr="disabled" wire:target="update">
            <i class="fa fa-check" aria-hidden="true" wire:loading.remove wire:target="update"></i>
            <span wire:loading.remove wire:target="update">Perbarui</span>
            <span wire:loading wire:target="update">Menyimpan...</span>
        </button>
    </x-slot:footer>
</x-app-drawer>
