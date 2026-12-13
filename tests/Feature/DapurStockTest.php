<?php

namespace Tests\Feature;

use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DapurStockTest extends TestCase
{
    use RefreshDatabase;

    private User $dapur;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dapur = User::factory()->dapur()->create(['name' => 'Siti']);
    }

    private function ayam(): StockItem
    {
        return app(StockService::class)->ayam()->fresh();
    }

    public function test_dapur_dashboard_and_pages_render(): void
    {
        foreach ([
            route('dapur.dashboard'), route('dapur.ayam'), route('dapur.bahan.index'), route('dapur.perlengkapan.index'),
            route('dapur.bahan.create'), route('dapur.masuk'), route('dapur.keluar'), route('dapur.riwayat'),
        ] as $url) {
            $this->actingAs($this->dapur)->get($url)->assertOk();
        }
    }

    public function test_add_chicken_stock_logs_who_and_when(): void
    {
        $this->actingAs($this->dapur)->post(route('dapur.ayam.tambah'), ['jumlah' => 40, 'keterangan' => 'Masak pagi'])
            ->assertSessionHas('success');

        $this->assertEquals(40, (float) $this->ayam()->quantity);

        $m = StockMovement::firstOrFail();
        $this->assertSame('masuk', $m->type);
        $this->assertEquals(0, (float) $m->stock_before);
        $this->assertEquals(40, (float) $m->stock_after);
        $this->assertSame($this->dapur->id, $m->user_id);
        $this->assertNotNull($m->occurred_at);
    }

    public function test_chicken_add_validation(): void
    {
        $this->actingAs($this->dapur)->post(route('dapur.ayam.tambah'), ['jumlah' => 0])->assertSessionHasErrors('jumlah');
        $this->actingAs($this->dapur)->post(route('dapur.ayam.tambah'), ['jumlah' => 'abc'])->assertSessionHasErrors('jumlah');
        $this->assertSame(0, StockMovement::count());
    }

    public function test_correction_requires_reason_and_keeps_history(): void
    {
        app(StockService::class)->masuk($this->ayam(), 20, null, $this->dapur);

        $this->actingAs($this->dapur)->post(route('dapur.ayam.koreksi'), ['stok_baru' => 15])->assertSessionHasErrors('alasan');

        $this->actingAs($this->dapur)->post(route('dapur.ayam.koreksi'), ['stok_baru' => 15, 'alasan' => 'Dua potong jatuh'])
            ->assertSessionHas('success');

        $this->assertEquals(15, (float) $this->ayam()->quantity);

        $m = StockMovement::where('type', 'koreksi')->firstOrFail();
        $this->assertEquals(-5, (float) $m->quantity_change);
        $this->assertEquals(20, (float) $m->stock_before);
        $this->assertSame('Dua potong jatuh', $m->note);
        $this->assertSame(2, StockMovement::count()); // riwayat lama tetap ada
    }

    public function test_cancel_manual_entry_creates_reversal_and_keeps_original(): void
    {
        $service = app(StockService::class);
        $movement = $service->masuk($this->ayam(), 10, 'salah input', $this->dapur);

        $this->actingAs($this->dapur)->post(route('dapur.riwayat.batal', $movement), ['alasan' => 'Salah input jumlah'])
            ->assertSessionHas('success');

        $this->assertEquals(0, (float) $this->ayam()->quantity);
        $this->assertDatabaseHas('stock_movements', ['id' => $movement->id]);
        $this->assertDatabaseHas('stock_movements', ['type' => 'pembatalan', 'reversal_of_id' => $movement->id]);

        // tidak bisa dibatalkan dua kali
        $this->actingAs($this->dapur)->post(route('dapur.riwayat.batal', $movement), ['alasan' => 'Coba lagi'])
            ->assertSessionHas('error');
        $this->assertSame(1, StockMovement::where('type', 'pembatalan')->count());
    }

    public function test_cancelling_an_entry_cannot_push_stock_negative(): void
    {
        $service = app(StockService::class);
        $in = $service->masuk($this->ayam(), 10, null, $this->dapur);
        $service->keluar($this->ayam(), 8, 'terpakai', $this->dapur);

        $this->actingAs($this->dapur)->post(route('dapur.riwayat.batal', $in), ['alasan' => 'Salah catat'])
            ->assertSessionHas('error');

        $this->assertEquals(2, (float) $this->ayam()->quantity);
    }

    public function test_crud_raw_material(): void
    {
        $this->actingAs($this->dapur)->post(route('dapur.bahan.store'), [
            'name' => 'Tepung', 'category' => 'Tepung', 'unit' => 'Kg', 'min_stock' => 5, 'stok_awal' => 20,
        ])->assertRedirect(route('dapur.bahan.index'));

        $item = StockItem::where('name', 'Tepung')->firstOrFail();
        $this->assertSame('bahan_baku', $item->type);
        $this->assertSame('BB-'.str_pad((string) $item->id, 4, '0', STR_PAD_LEFT), $item->code);
        $this->assertEquals(20, (float) $item->quantity);
        $this->assertSame(1, $item->movements()->where('note', 'Stok awal')->count());

        // nama dobel ditolak
        $this->actingAs($this->dapur)->post(route('dapur.bahan.store'), [
            'name' => 'Tepung', 'category' => 'Tepung', 'unit' => 'Kg', 'min_stock' => 5,
        ])->assertSessionHasErrors('name');

        // satuan di luar daftar ditolak
        $this->actingAs($this->dapur)->post(route('dapur.bahan.store'), [
            'name' => 'Gula', 'category' => 'Bumbu', 'unit' => 'Ton', 'min_stock' => 1,
        ])->assertSessionHasErrors('unit');

        $this->actingAs($this->dapur)->put(route('dapur.bahan.update', $item), [
            'name' => 'Tepung Terigu', 'category' => 'Tepung', 'unit' => 'Kg', 'min_stock' => 8,
        ])->assertRedirect(route('dapur.bahan.index'));

        $this->assertSame('Tepung Terigu', $item->fresh()->name);
        $this->assertEquals(8, (float) $item->fresh()->min_stock);
        $this->assertEquals(20, (float) $item->fresh()->quantity); // stok tidak berubah lewat edit

        $this->actingAs($this->dapur)->post(route('dapur.bahan.toggle', $item));
        $this->assertFalse($item->fresh()->is_active);
        $this->assertDatabaseHas('stock_items', ['id' => $item->id]); // tidak dihapus

        $this->actingAs($this->dapur)->post(route('dapur.bahan.toggle', $item));
        $this->assertTrue($item->fresh()->is_active);
    }

    public function test_equipment_and_raw_material_are_separate_lists(): void
    {
        $service = app(StockService::class);
        $service->createItem(['type' => 'bahan_baku', 'name' => 'Beras', 'category' => 'Beras', 'unit' => 'Kg', 'min_stock' => 1], null);
        $service->createItem(['type' => 'perlengkapan', 'name' => 'Tisu', 'category' => 'Pendukung', 'unit' => 'Pack', 'min_stock' => 1], null);

        $this->actingAs($this->dapur)->get(route('dapur.bahan.index'))->assertSee('Beras')->assertDontSee('Tisu');
        $this->actingAs($this->dapur)->get(route('dapur.perlengkapan.index'))->assertSee('Tisu')->assertDontSee('Beras');

        // barang bahan tidak bisa diedit lewat route perlengkapan
        $beras = StockItem::where('name', 'Beras')->first();
        $this->actingAs($this->dapur)->get(route('dapur.perlengkapan.edit', $beras))->assertNotFound();
    }

    public function test_goods_in_and_out_with_history_and_no_negative_stock(): void
    {
        $item = app(StockService::class)->createItem(['type' => 'bahan_baku', 'name' => 'Minyak', 'category' => 'Minyak', 'unit' => 'Liter', 'min_stock' => 5], null);

        $this->actingAs($this->dapur)->post(route('dapur.masuk.store'), [
            'stock_item_id' => $item->id, 'jumlah' => 12.5, 'tanggal' => now()->toDateString(), 'keterangan' => 'Kiriman supplier',
        ])->assertRedirect(route('dapur.masuk'));

        $this->assertEquals(12.5, (float) $item->fresh()->quantity);

        $this->actingAs($this->dapur)->post(route('dapur.keluar.store'), [
            'stock_item_id' => $item->id, 'jumlah' => 4, 'keterangan' => 'Dipakai goreng pagi',
        ])->assertRedirect(route('dapur.keluar'));

        $this->assertEquals(8.5, (float) $item->fresh()->quantity);

        // keluar melebihi stok ditolak
        $this->actingAs($this->dapur)->post(route('dapur.keluar.store'), [
            'stock_item_id' => $item->id, 'jumlah' => 9, 'keterangan' => 'Terlalu banyak',
        ])->assertSessionHasErrors('jumlah');

        $this->assertEquals(8.5, (float) $item->fresh()->quantity);

        $last = StockMovement::where('stock_item_id', $item->id)->where('type', 'keluar')->firstOrFail();
        $this->assertEquals(12.5, (float) $last->stock_before);
        $this->assertEquals(8.5, (float) $last->stock_after);
        $this->assertSame($this->dapur->id, $last->user_id);

        // tanggal masa depan ditolak, keterangan wajib
        $this->actingAs($this->dapur)->post(route('dapur.masuk.store'), [
            'stock_item_id' => $item->id, 'jumlah' => 1, 'tanggal' => now()->addDays(3)->toDateString(), 'keterangan' => 'x y z',
        ])->assertSessionHasErrors('tanggal');
        $this->actingAs($this->dapur)->post(route('dapur.masuk.store'), [
            'stock_item_id' => $item->id, 'jumlah' => 1,
        ])->assertSessionHasErrors('keterangan');
    }

    public function test_cannot_move_stock_of_inactive_item_or_chicken_through_goods_form(): void
    {
        $service = app(StockService::class);
        $off = $service->createItem(['type' => 'perlengkapan', 'name' => 'Kotak', 'category' => 'Kemasan', 'unit' => 'Pack', 'min_stock' => 1], null);
        $off->update(['is_active' => false]);

        $this->actingAs($this->dapur)->post(route('dapur.masuk.store'), [
            'stock_item_id' => $off->id, 'jumlah' => 1, 'keterangan' => 'coba coba',
        ])->assertSessionHasErrors('stock_item_id');

        $this->actingAs($this->dapur)->post(route('dapur.masuk.store'), [
            'stock_item_id' => $service->ayam()->id, 'jumlah' => 1, 'keterangan' => 'coba coba',
        ])->assertSessionHasErrors('stock_item_id');
    }

    public function test_low_stock_warning_is_shown(): void
    {
        $service = app(StockService::class);
        $service->createItem(['type' => 'bahan_baku', 'name' => 'Saus', 'category' => 'Saus', 'unit' => 'Liter', 'min_stock' => 5], null, 2);

        $this->actingAs($this->dapur)->get(route('dapur.dashboard'))->assertSee('Perlu diisi ulang')->assertSee('Saus')->assertSee('Menipis');
        $this->actingAs($this->dapur)->get(route('dapur.bahan.index', ['menipis' => 1]))->assertSee('Saus');
    }

    public function test_concurrent_style_double_submit_does_not_go_negative(): void
    {
        $service = app(StockService::class);
        $item = $service->createItem(['type' => 'bahan_baku', 'name' => 'Bumbu', 'category' => 'Bumbu', 'unit' => 'Kg', 'min_stock' => 1], null, 5);

        $service->keluar($item, 5, 'a', $this->dapur);

        $this->expectException(\App\Exceptions\InsufficientStockException::class);
        $service->keluar($item, 1, 'b', $this->dapur);
    }
}
