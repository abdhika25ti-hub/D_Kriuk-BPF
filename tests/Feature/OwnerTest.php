<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\StockItem;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->owner()->create();
    }

    private function order(string $code, string $payment, int $ayam, int $teh, ?string $paidAt = null, string $status = 'Pesanan Masuk'): Order
    {
        $order = Order::create([
            'order_code' => $code,
            'customer_name' => 'Pelanggan '.$code,
            'payment_method' => 'Tunai',
            'total_price' => $ayam * 8000 + $teh * 5000,
            'payment_status' => $payment,
            'order_status' => $status,
            'paid_at' => $paidAt,
        ]);

        if ($ayam) {
            OrderDetail::create(['order_id' => $order->id, 'product_name' => 'Ayam Original', 'variant' => 'x', 'category' => 'ayam', 'quantity' => $ayam, 'unit_price' => 8000, 'subtotal' => $ayam * 8000]);
        }
        if ($teh) {
            OrderDetail::create(['order_id' => $order->id, 'product_name' => 'Teh Es', 'variant' => 'Satuan', 'category' => 'tambahan', 'quantity' => $teh, 'unit_price' => 5000, 'subtotal' => $teh * 5000]);
        }

        return $order;
    }

    public function test_owner_pages_render(): void
    {
        foreach ([
            route('owner.dashboard'), route('owner.stok'), route('owner.stok.riwayat'), route('owner.transaksi'),
            route('owner.laporan'), route('owner.laporan', ['periode' => 'mingguan']), route('owner.laporan', ['periode' => 'bulanan']),
            route('owner.pegawai.index'), route('owner.pegawai.create'),
        ] as $url) {
            $this->actingAs($this->owner)->get($url)->assertOk();
        }
    }

    public function test_revenue_counts_only_confirmed_payments(): void
    {
        $this->order('DK-PAID01', 'Lunas', 2, 1, now()->toDateTimeString(), 'Selesai');   // 21.000
        $this->order('DK-PAID02', 'Lunas', 1, 0, now()->toDateTimeString());              // 8.000
        $this->order('DK-WAIT01', 'Menunggu Pembayaran', 5, 5);                           // tidak dihitung

        $response = $this->actingAs($this->owner)->get(route('owner.dashboard'))->assertOk();

        $response->assertSee('Rp29.000');
        $response->assertDontSee('Rp94.000'); // 29.000 + 65.000 jika belum bayar ikut dihitung

        $report = app(\App\Services\SalesReport::class);
        [$from, $to] = $report->range('harian', now());
        $summary = $report->summary($from, $to);

        $this->assertSame(2, $summary['transactions']);
        $this->assertEquals(29000, $summary['revenue']);
        $this->assertSame(3, $summary['chicken']);
        $this->assertSame(4, $summary['items']);
    }

    public function test_reports_by_period_and_csv(): void
    {
        $this->order('DK-A', 'Lunas', 2, 0, now()->toDateTimeString());
        $this->order('DK-B', 'Lunas', 1, 0, now()->subDays(2)->toDateTimeString());
        $this->order('DK-C', 'Lunas', 1, 0, now()->subMonths(2)->toDateTimeString());

        $report = app(\App\Services\SalesReport::class);

        [$f, $t] = $report->range('harian', now());
        $this->assertSame(1, $report->summary($f, $t)['transactions']);

        [$f, $t] = $report->range('bulanan', now());
        $this->assertLessThanOrEqual(2, $report->summary($f, $t)['transactions']);
        $this->assertCount($f->daysInMonth, $report->daily($f, $t));

        $top = $report->topProducts(now()->subYear(), now()->endOfDay());
        $this->assertSame('Ayam Original', $top->first()->product_name);
        $this->assertSame(4, (int) $top->first()->qty);

        $csv = $this->actingAs($this->owner)->get(route('owner.laporan.csv', ['periode' => 'harian']));
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', $csv->headers->get('Content-Type'));
        $this->assertStringContainsString('Total pendapatan', $csv->streamedContent());
    }

    public function test_transaction_search_and_filters(): void
    {
        $this->order('DK-ABC123', 'Lunas', 1, 0, now()->toDateTimeString(), 'Selesai');
        $this->order('DK-XYZ789', 'Menunggu Pembayaran', 1, 0);

        $this->actingAs($this->owner)->get(route('owner.transaksi', ['q' => 'ABC']))->assertSee('DK-ABC123')->assertDontSee('DK-XYZ789');
        $this->actingAs($this->owner)->get(route('owner.transaksi', ['pembayaran' => 'Menunggu Pembayaran']))->assertSee('DK-XYZ789')->assertDontSee('DK-ABC123');
        $this->actingAs($this->owner)->get(route('owner.transaksi', ['status' => 'Selesai']))->assertSee('DK-ABC123')->assertDontSee('DK-XYZ789');
        $this->actingAs($this->owner)->get(route('owner.transaksi', ['dari' => now()->addDay()->toDateString()]))->assertDontSee('DK-ABC123');

        $order = Order::where('order_code', 'DK-ABC123')->first();
        $this->actingAs($this->owner)->get(route('owner.transaksi.show', $order))->assertOk()->assertSee('Ayam Original');
    }

    public function test_owner_sets_minimum_stock_and_sees_monitoring(): void
    {
        $service = app(StockService::class);
        $item = $service->createItem(['type' => 'bahan_baku', 'name' => 'Beras', 'category' => 'Beras', 'unit' => 'Kg', 'min_stock' => 2], null, 5);

        $this->actingAs($this->owner)->get(route('owner.stok', ['menipis' => 1]))->assertDontSee('Beras');

        $this->actingAs($this->owner)->post(route('owner.stok.min', $item), ['min_stock' => 10])->assertSessionHas('success');
        $this->assertEquals(10, (float) $item->fresh()->min_stock);

        $this->actingAs($this->owner)->get(route('owner.stok', ['menipis' => 1]))->assertSee('Beras');
        $this->actingAs($this->owner)->post(route('owner.stok.min', $item), ['min_stock' => -1])->assertSessionHasErrors('min_stock');

        $service->masuk($service->ayam(), 7, 'Masak pagi', $this->owner);
        $this->actingAs($this->owner)->get(route('owner.stok.riwayat', ['tipe' => StockItem::TYPE_AYAM]))->assertSee('Masak pagi');
    }

    public function test_employee_management(): void
    {
        $this->actingAs($this->owner)->post(route('owner.pegawai.store'), [
            'name' => 'Rina', 'username' => 'rina', 'email' => '', 'role' => 'kasir',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('owner.pegawai.index'));

        $rina = User::where('username', 'rina')->firstOrFail();
        $this->assertSame('kasir', $rina->role);
        $this->assertTrue($rina->is_active);
        $this->assertNotSame('rahasia123', $rina->getRawOriginal('password'));

        // username dobel dan password tak cocok ditolak
        $this->actingAs($this->owner)->post(route('owner.pegawai.store'), [
            'name' => 'Rini', 'username' => 'rina', 'role' => 'kasir', 'password' => 'abcdefgh', 'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['username', 'password']);

        // ubah role dan reset password
        $this->actingAs($this->owner)->put(route('owner.pegawai.update', $rina), [
            'name' => 'Rina', 'username' => 'rina', 'role' => 'dapur', 'password' => 'barubaru123', 'password_confirmation' => 'barubaru123',
        ])->assertRedirect(route('owner.pegawai.index'));

        $this->assertSame('dapur', $rina->fresh()->role);
        $this->post('/logout');
        $this->post('/login', ['login' => 'rina', 'password' => 'barubaru123'])->assertRedirect(route('dapur.dashboard'));
        $this->post('/logout');

        // nonaktifkan: tidak dihapus, tidak bisa login
        $this->actingAs($this->owner)->post(route('owner.pegawai.toggle', $rina));
        $this->assertFalse($rina->fresh()->is_active);
        $this->assertDatabaseHas('users', ['id' => $rina->id]);
        $this->post('/logout');
        $this->post('/login', ['login' => 'rina', 'password' => 'barubaru123'])->assertSessionHasErrors('login');
    }

    public function test_owner_cannot_lock_everyone_out(): void
    {
        $this->actingAs($this->owner)->post(route('owner.pegawai.toggle', $this->owner))->assertSessionHas('error');
        $this->assertTrue($this->owner->fresh()->is_active);

        $this->actingAs($this->owner)->put(route('owner.pegawai.update', $this->owner), [
            'name' => $this->owner->name, 'username' => $this->owner->username, 'role' => 'kasir',
        ])->assertSessionHasErrors('role');
        $this->assertSame('owner', $this->owner->fresh()->role);
    }
}
