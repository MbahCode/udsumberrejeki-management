<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CodeGeneratorService;
use App\Services\StockProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        protected CodeGeneratorService $codeGenerator,
        protected StockProductService $stockService
    ) {}

    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode', 'like', "%{$request->search}%")
                    ->orWhere('nama', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('satuan')) {
            $query->where('satuan', $request->satuan);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        // Tambahkan info stok ke setiap produk
        $products->getCollection()->transform(function ($product) {
            $product->current_stock = $this->stockService->getCurrentStock($product->id);

            return $product;
        });

        return view('master.produk.index', compact('products'));
    }

    public function create()
    {
        $kode = $this->codeGenerator->generateProductCode();

        return view('master.produk.create', compact('kode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:products,kode',
            'nama' => 'required|string|max:255',
            'satuan' => 'required|in:pcs,ball',
            'harga_jual_default' => 'required|numeric|min:0',
            'min_stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Product::create($validated);

        return redirect()->route('master.produk.index')
            ->with('success', 'Data produk berhasil ditambahkan');
    }

    public function show(Product $produk)
    {
        $currentStock = $this->stockService->getCurrentStock($produk->id);
        $stockMovements = $this->stockService->getStockMovements($produk->id);

        return view('master.produk.show', compact('produk', 'currentStock', 'stockMovements'));
    }

    public function edit(Product $produk)
    {
        return view('master.produk.edit', compact('produk'));
    }

    public function update(Request $request, Product $produk)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:products,kode,'.$produk->id,
            'nama' => 'required|string|max:255',
            'satuan' => 'required|in:pcs,ball',
            'harga_jual_default' => 'required|numeric|min:0',
            'min_stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $produk->update($validated);

        return redirect()->route('master.produk.index')
            ->with('success', 'Data produk berhasil diupdate');
    }

    public function destroy(Product $produk)
    {
        $produk->delete();

        return redirect()->route('master.produk.index')
            ->with('success', 'Data produk berhasil dihapus');
    }
}
