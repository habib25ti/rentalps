@props([
    'rows' => 5,
    'columns' => 6,
])

<div class="app-skeleton-table" wire:loading.delay
    wire:target="gotoPage,nextPage,previousPage,setPage" aria-hidden="true">
    <div class="sk-table-head">
        @for ($c = 0; $c < $columns; $c++)
            <span class="sk sk-cell sk-cell--head"></span>
        @endfor
    </div>
    @for ($r = 0; $r < $rows; $r++)
        <div class="sk-table-row">
            @for ($c = 0; $c < $columns; $c++)
                <span class="sk sk-cell"></span>
            @endfor
        </div>
    @endfor
</div>
