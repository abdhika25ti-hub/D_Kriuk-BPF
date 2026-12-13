<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'customer_name' => 'Budi',
            'payment_method' => 'Tunai',
            'items' => [
                ['product_name' => 'Ayam Original', 'variant' => 'Paha Bawah / Sayap', 'quantity' => 2, 'unit_price' => 8000],
                ['product_name' => 'Ayam Hot', 'variant' => 'Paha Atas / Dada', 'quantity' => 1, 'unit_price' => 10000],
                ['product_name' => 'Teh Es', 'variant' => 'Satuan', 'quantity' => 3, 'unit_price' => 5000],
            ],
        ], $override);
    }

    private function makeOrder(int $ayam = 3): Order
    {
        $this->postJson('/orders', $this->payload([
            'items' => [
                ['product_name' => 'Ayam Original', 'variant' => 'x', 'quantity' => $ayam, 'unit_price' => 8000],
                ['product_name' => 'Nasi Putih', 'variant' => 'Satuan', 'quantity' => 2, 'unit_price' => 4000],
            ],
        ]))->assertCreated();

        return Order::latest('id')->firstOrFail();
    }

    private function setChicken(int $qty): void
    {
        $service = app(StockService::class);
        $ayam = $service->ayam();

        if ($qty > 0) {
            $service->masuk($ayam, $qty, 'uji', null);
        }
    }

    public function test_customer_order_is_saved_with_categories_and_total(): void
    {
        $response = $this->postJson('/orders', $this->payload())->assertCreated();

        $order = Order::where('order_code', $response->json('order_code'))->firstOrFail();

        $this->assertEquals(41000, (float) $order->total_price);
        $this->assertSame(Order::PAY_PENDING, $order->payment_status);
        $this->assertSame(Order::ST_NEW, $order->order_status);
        $this->assertSame(3, $order->chickenQuantity());
        $this->assertSame('tambahan', $order->details->firstWhere('product_name', 'Teh Es')->category);
    }

    public function test_invalid_order_is_rejected(): void
    {
        $this->postJson('/orders', $this->payload(['payment_method' => 'Kartu']))->assertStatus(422);
        $this->postJson('/orders', $this->payload(['items' => []]))->assertStatus(422);
        $this->postJson('/orders', $this->payload(['items' => [['product_name' => 'Ayam', 'quantity' => 0, 'unit_price' => 1]]]))->assertStatus(422);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_confirming_payment_reduces_chicken_stock_exactly_once(): void
    {
        $this->setChicken(10);
        $kasir = User::factory()->kasir()->create();
        $order = $this->makeOrder(3);

        $this->actingAs($kasir)->post(route('kasir.konfirmasiPembayaran', $order->id))
            ->assertRedirect(route('kasir.detail', $order->id))
            ->assertSessionHas('success');

        $this->assertEquals(7, (float) app(StockService::class)->ayam()->fresh()->quantity);

        // klik ulang tidak boleh memotong lagi
        $this->actingAs($kasir)->post(route('kasir.konfirmasiPembayaran', $order->id))->assertSessionHas('error');

        $this->assertEquals(7, (float) app(StockService::class)->ayam()->fresh()->quantity);
        $this->assertSame(1, StockMovement::where('order_id', $order->id)->count());

        $order->refresh();
        $this->assertSame(Order::PAY_PAID, $order->payment_status);
        $this->assertSame(Order::ST_PREP, $order->order_status);
        $this->assertNotNull($order->paid_at);
        $this->assertSame($kasir->id, $order->confirmed_by);
    }

    public function test_only_chicken_counts_for_stock(): void
    {
        $this->setChicken(5);
        $kasir = User::factory()->kasir()->create();
        $order = $this->makeOrder(2); // 2 ayam + 2 nasi

        $this->actingAs($kasir)->post(route('kasir.konfirmasiPembayaran', $order->id));

        $this->assertEquals(3, (float) app(StockService::class)->ayam()->fresh()->quantity);
    }

    public function test_insufficient_stock_blocks_payment_and_never_goes_negative(): void
    {
        $this->setChicken(2);
        $kasir = User::factory()->kasir()->create();
        $order = $this->makeOrder(3);

        $this->actingAs($kasir)->post(route('kasir.konfirmasiPembayaran', $order->id))
            ->assertSessionHas('error');

        $order->refresh();
        $this->assertSame(Order::PAY_PENDING, $order->payment_status);
        $this->assertEquals(2, (float) app(StockService::class)->ayam()->fresh()->quantity);
        $this->assertSame(0, StockMovement::where('order_id', $order->id)->count());
    }

    public function test_unpaid_order_does_not_touch_stock(): void
    {
        $this->setChicken(10);
        $this->makeOrder(4);

        $this->assertEquals(10, (float) app(StockService::class)->ayam()->fresh()->quantity);
    }

    public function test_status_flow_and_no_extra_stock_deduction(): void
    {
        $this->setChicken(10);
        $kasir = User::factory()->kasir()->create();
        $order = $this->makeOrder(3);

        // belum lunas: tidak boleh langsung siap diambil
        $this->actingAs($kasir)->post(route('kasir.siapDiambil', $order->id))->assertSessionHas('error');
        $this->assertSame(Order::ST_NEW, $order->fresh()->order_status);

        $this->actingAs($kasir)->post(route('kasir.konfirmasiPembayaran', $order->id));
        $this->actingAs($kasir)->post(route('kasir.selesai', $order->id))->assertSessionHas('error'); // lompat status

        $this->actingAs($kasir)->post(route('kasir.siapDiambil', $order->id))->assertSessionHas('success');
        $this->assertSame(Order::ST_READY, $order->fresh()->order_status);

        $this->actingAs($kasir)->post(route('kasir.selesai', $order->id))->assertSessionHas('success');
        $this->assertSame(Order::ST_DONE, $order->fresh()->order_status);

        $this->assertEquals(7, (float) app(StockService::class)->ayam()->fresh()->quantity);
    }

    public function test_cashier_pages_render_with_all_tabs(): void
    {
        $kasir = User::factory()->kasir()->create();
        $order = $this->makeOrder(1);

        foreach (['semua', 'menunggu', 'disiapkan', 'siap', 'selesai'] as $tab) {
            $this->actingAs($kasir)->get(route('kasir.index', ['status' => $tab]))->assertOk();
        }

        $this->actingAs($kasir)->get(route('kasir.index'))->assertSee($order->order_code);
        $this->actingAs($kasir)->get(route('kasir.detail', $order->id))->assertOk()->assertSee('Konfirmasi Pembayaran');
    }
}
