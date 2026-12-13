<?php

namespace App\Http\Controllers\Dapur;

use App\Http\Controllers\Controller;
use App\Models\StockItem;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD bahan baku dan perlengkapan. Satu controller untuk dua jenis,
 * dibedakan lewat parameter route "type" dan "slug".
 */
class StockItemController extends Controller
{
    public function __construct(private StockService $stock)
    {
    }

    public function index(Request $request)
    {
        [$type, $slug] = $this->ctx($request);

        $status = in_array($request->query('status'), ['aktif', 'nonaktif', 'semua'], true)
            ? $request->query('status')
            : 'aktif';

        $items = StockItem::ofType($type)
            ->when($status === 'aktif', fn ($q) => $q->where('is_active', true))
            ->when($status === 'nonaktif', fn ($q) => $q->where('is_active', false))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->query('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)
                    ->orWhere('code', 'like', $term)
                    ->orWhere('category', 'like', $term));
            })
            ->when($request->filled('kategori'), fn ($q) => $q->where('category', $request->query('kategori')))
            ->when($request->boolean('menipis'), fn ($q) => $q->low())
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $categories = StockItem::ofType($type)->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        $meta = $this->meta($type, $slug);

        return view('dapur.items.index', compact('items', 'categories', 'meta', 'status'));
    }

    public function create(Request $request)
    {
        [$type, $slug] = $this->ctx($request);

        return view('dapur.items.form', [
            'item' => new StockItem(['unit' => 'Pcs', 'min_stock' => 0]),
            'meta' => $this->meta($type, $slug),
            'categories' => $this->categories($type),
        ]);
    }

    public function store(Request $request)
    {
        [$type, $slug] = $this->ctx($request);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('stock_items', 'name')->where('type', $type)],
            'category' => ['required', 'string', 'max:60'],
            'unit' => ['required', Rule::in(StockItem::UNITS)],
            'min_stock' => ['required', 'numeric', 'min:0', 'max:999999'],
            'stok_awal' => ['nullable', 'numeric', 'min:0', 'max:999999'],
        ]);

        $this->stock->createItem([
            'type' => $type,
            'name' => $data['name'],
            'category' => $data['category'],
            'unit' => $data['unit'],
            'min_stock' => $data['min_stock'],
        ], $request->user(), (float) ($data['stok_awal'] ?? 0));

        return redirect()
            ->route("dapur.$slug.index")
            ->with('success', $data['name'].' ditambahkan.');
    }

    public function edit(Request $request, StockItem $item)
    {
        [$type, $slug] = $this->ctx($request);
        $this->ensureType($item, $type);

        return view('dapur.items.form', [
            'item' => $item,
            'meta' => $this->meta($type, $slug),
            'categories' => $this->categories($type),
        ]);
    }

    public function update(Request $request, StockItem $item)
    {
        [$type, $slug] = $this->ctx($request);
        $this->ensureType($item, $type);

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('stock_items', 'name')->where('type', $type)->ignore($item->id),
            ],
            'category' => ['required', 'string', 'max:60'],
            'unit' => ['required', Rule::in(StockItem::UNITS)],
            'min_stock' => ['required', 'numeric', 'min:0', 'max:999999'],
        ]);

        $item->update($data);

        return redirect()
            ->route("dapur.$slug.index")
            ->with('success', 'Data '.$item->name.' diperbarui.');
    }

    public function toggle(Request $request, StockItem $item)
    {
        [$type, $slug] = $this->ctx($request);
        $this->ensureType($item, $type);

        $item->update(['is_active' => ! $item->is_active]);

        return back()->with(
            'success',
            $item->name.($item->is_active ? ' diaktifkan kembali.' : ' dinonaktifkan.')
        );
    }

    /** Jenis barang dan slug route diambil dari default route (bahan atau perlengkapan). */
    private function ctx(Request $request): array
    {
        return [$request->route('type'), $request->route('slug')];
    }

    private function ensureType(StockItem $item, string $type): void
    {
        abort_unless($item->type === $type, 404);
    }

    private function categories(string $type)
    {
        return StockItem::ofType($type)->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
    }

    private function meta(string $type, string $slug): array
    {
        return [
            'type' => $type,
            'slug' => $slug,
            'title' => StockItem::TYPES[$type],
            'noun' => strtolower(StockItem::TYPES[$type]),
        ];
    }
}
