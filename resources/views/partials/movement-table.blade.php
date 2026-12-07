{{-- Butuh $movements. Opsional: $showItem (default true), $cancel (default false). --}}
@php
    $showItem = $showItem ?? true;
    $cancel = $cancel ?? false;
@endphp

<div class="table-wrap">
    <table class="data">
        <thead>
            <tr>
                <th>Waktu</th>
                @if ($showItem) <th>Barang</th> @endif
                <th>Jenis</th>
                <th class="num">Perubahan</th>
                <th class="num">Stok</th>
                <th>Keterangan</th>
                <th>Petugas</th>
                @if ($cancel) <th></th> @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($movements as $m)
                <tr>
                    <td>{{ $m->occurred_at->translatedFormat('d M Y') }}<div class="sub">{{ $m->occurred_at->format('H:i') }}</div></td>

                    @if ($showItem)
                        <td>
                            <div class="name">{{ $m->item->name }}</div>
                            <div class="sub">{{ $m->item->code }} · {{ $m->item->typeLabel() }}</div>
                        </td>
                    @endif

                    <td>
                        <span class="chip {{ $m->type === 'masuk' ? 'chip-ok' : ($m->type === 'keluar' ? 'chip-out' : 'chip-info') }}">{{ $m->typeLabel() }}</span>
                    </td>

                    <td class="num">
                        <span class="{{ (float) $m->quantity_change >= 0 ? 'plus' : 'minus' }}">
                            {{ (float) $m->quantity_change >= 0 ? '+' : '-' }}@qty(abs((float) $m->quantity_change))
                        </span>
                        <div class="sub">{{ $m->item->unit }}</div>
                    </td>

                    <td class="num">@qty($m->stock_before) → @qty($m->stock_after)</td>

                    <td>
                        {{ $m->note ?: '-' }}
                        @if ($m->order)
                            <div class="sub">Pesanan {{ $m->order->order_code }}</div>
                        @endif
                        @if ($m->reversalOf)
                            <div class="sub">Membatalkan catatan {{ $m->reversalOf->occurred_at->format('d/m H:i') }}</div>
                        @endif
                        @if ($m->reversal)
                            <div class="sub"><span class="chip chip-off">Dibatalkan</span></div>
                        @endif
                    </td>

                    <td>{{ $m->user?->name ?? '-' }}</td>

                    @if ($cancel)
                        <td>
                            @if ($m->canBeCancelled())
                                <button type="button" class="btn btn-danger-ghost btn-sm"
                                    data-dialog-open="cancelDialog"
                                    data-form-action="{{ route('dapur.riwayat.batal', $m) }}"
                                    data-fill-item="{{ $m->item->name }} ({{ $m->typeLabel() }} {{ \App\Models\StockItem::formatNumber(abs((float) $m->quantity_change)) }} {{ $m->item->unit }})">
                                    Batalkan
                                </button>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ 6 + ($showItem ? 1 : 0) + ($cancel ? 1 : 0) }}" class="empty">Belum ada catatan stok.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $movements->links() }}

@if ($cancel)
    <dialog class="modal" id="cancelDialog">
        <h2>Batalkan catatan stok</h2>
        <p class="lead">Catatan <strong data-fill="item"></strong> akan dibatalkan dengan catatan lawan. Catatan lama tidak dihapus.</p>

        <form method="POST" action="" class="form">
            @csrf
            <div class="field">
                <label for="cancelReason">Alasan pembatalan</label>
                <textarea class="input" id="cancelReason" name="alasan" required minlength="5" maxlength="255" placeholder="Contoh: salah input jumlah"></textarea>
            </div>
            <div class="actions">
                <button type="button" class="btn btn-ghost" data-dialog-close>Tutup</button>
                <button type="submit" class="btn btn-primary">Batalkan catatan</button>
            </div>
        </form>
    </dialog>
@endif
