@props([
    'id' => 'appDrawer',
    'title' => 'Panel',
    'subtitle' => null,
    'open' => true,
    'closeAction' => null,
    'icon' => null,
    'size' => 'md',
    'side' => 'left',
])

@if ($open)
    <div class="app-overlay-backdrop app-drawer-backdrop" aria-hidden="true"
        @if ($closeAction) wire:click="{{ $closeAction }}" @endif></div>

    <aside id="{{ $id }}" class="app-drawer app-drawer--{{ $size }} {{ $side === 'right' ? 'app-drawer--right' : '' }}" role="dialog" aria-modal="true"
        aria-labelledby="{{ $id }}Title" data-app-overlay data-app-drawer>
        <header class="app-overlay-head">
            <div class="app-overlay-heading">
                @if ($icon)
                    <span class="app-overlay-icon" aria-hidden="true"><i class="{{ $icon }}"></i></span>
                @endif
                <div>
                    <h2 class="app-overlay-title" id="{{ $id }}Title" data-no-split>{{ $title }}</h2>
                    @if ($subtitle)
                        <p class="app-overlay-subtitle">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            <button type="button" class="app-overlay-close" aria-label="Tutup panel"
                @if ($closeAction) wire:click="{{ $closeAction }}" @endif>
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </header>

        <div class="app-overlay-body" data-lenis-prevent>
            {{ $slot }}
        </div>

        @isset($footer)
            <footer class="app-overlay-foot">
                {{ $footer }}
            </footer>
        @endisset
    </aside>
@endif
