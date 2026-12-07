@extends('layouts.staff')
@section('title', 'Riwayat Stok')

@section('content')
    <div class="page-head">
        <div>
            <h1>Riwayat stok</h1>
            <p>Semua perubahan stok ayam, bahan baku, dan perlengkapan. Catatan tidak pernah dihapus, hanya dibatalkan dengan alasan.</p>
        </div>
    </div>

    <section class="card">
        @include('partials.movement-filters', ['filters' => $filters, 'items' => $items, 'action' => route('dapur.riwayat')])
        @include('partials.movement-table', ['movements' => $movements, 'showItem' => true, 'cancel' => true])
    </section>
@endsection
