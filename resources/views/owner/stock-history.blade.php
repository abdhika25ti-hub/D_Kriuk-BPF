@extends('layouts.staff')
@section('title', 'Riwayat Stok')

@section('content')
    <div class="page-head">
        <div>
            <h1>Riwayat stok</h1>
            <p>Penambahan ayam matang, barang masuk, dan barang keluar. Hanya untuk dilihat.</p>
        </div>
        <div class="actions">
            <div class="segmented">
                <a href="{{ route('owner.stok') }}">Stok</a>
                <a href="{{ route('owner.stok.riwayat') }}" aria-current="true">Riwayat</a>
            </div>
        </div>
    </div>

    <section class="card">
        @include('partials.movement-filters', ['filters' => $filters, 'items' => $items, 'action' => route('owner.stok.riwayat')])
        @include('partials.movement-table', ['movements' => $movements, 'showItem' => true, 'cancel' => false])
    </section>
@endsection
