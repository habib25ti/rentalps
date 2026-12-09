@props([
    'id' => 'appPopover',
    'title' => 'Edit',
    'subtitle' => null,
    'open' => true,
    'closeAction' => null,
    'anchor' => '',
    'icon' => null,
    'width' => 400,
])

@if ($open)
    <div class="app-overlay-backdrop app-popover-backdrop" aria-hidden="true"
        @if ($closeAction) wire:click="{{ $closeAction }}" @endif></div>

    <div id="{{ $id }}" class="app-popover" role="dialog" aria-modal="true"
        aria-labelledby="{{ $id }}Title" data-app-overlay data-app-popover data-anchor="{{ $anchor }}"
        style="--app-popover-width: {{ (int) $width }}px;">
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
    </div>
@endif
