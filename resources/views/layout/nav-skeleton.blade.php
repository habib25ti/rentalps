{{-- Full-page skeleton shown while a dashboard link is navigating. --}}
<div class="app-nav-skeleton" id="appNavSkeleton" aria-hidden="true">
    <div class="app-nav-skeleton-inner">
        <div class="sk sk-eyebrow"></div>
        <div class="sk sk-title"></div>
        <div class="sk sk-sub"></div>

        <div class="app-nav-skeleton-overview">
            <div class="app-nav-skeleton-cards">
                <div class="sk sk-card"></div>
                <div class="sk sk-card"></div>
                <div class="sk sk-card"></div>
            </div>
            <div class="sk sk-welcome"></div>
        </div>

        <div class="app-nav-skeleton-list">
            <div class="sk sk-toolbar"></div>
            <div class="sk-panel">
                <div class="sk-panel-head">
                    <span class="sk sk-cell sk-cell--head"></span>
                    <span class="sk sk-cell sk-cell--head"></span>
                    <span class="sk sk-cell sk-cell--head"></span>
                    <span class="sk sk-cell sk-cell--head"></span>
                </div>
                @for ($r = 0; $r < 6; $r++)
                    <div class="sk-panel-row">
                        <span class="sk sk-cell"></span>
                        <span class="sk sk-cell"></span>
                        <span class="sk sk-cell"></span>
                        <span class="sk sk-cell"></span>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</div>
