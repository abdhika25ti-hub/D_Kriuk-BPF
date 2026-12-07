{{-- Chip status dan bar isi stok. Butuh $item (StockItem). --}}
<span class="chip chip-{{ $item->statusKey() }}">{{ $item->statusLabel() }}</span>
<div class="meter {{ $item->statusKey() }}" style="margin-top:7px" role="img"
    aria-label="Stok {{ $item->statusLabel() }}">
    <i style="width: {{ max($item->fillPercent(), $item->isOut() ? 0 : 4) }}%"></i>
</div>
