<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Services\CodeGeneratorService;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function __construct(
        protected CodeGeneratorService $codeGenerator
    ) {}

    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode', 'like', "%{$request->search}%")
                    ->orWhere('nama', 'like', "%{$request->search}%")
                    ->orWhere('kontak', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $suppliers = $query->latest()->paginate(10)->withQueryString();

        return view('master.supplier.index', compact('suppliers'));
    }

    public function create()
    {
        $kode = $this->codeGenerator->generateSupplierCode();

        return view('master.supplier.create', compact('kode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:suppliers,kode',
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string|max:50',
            'npwp' => 'nullable|string|max:50',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Supplier::create($validated);

        return redirect()->route('master.supplier.index')
            ->with('success', 'Data supplier berhasil ditambahkan');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load(['krosokPurchases', 'payables']);

        return view('master.supplier.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('master.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:suppliers,kode,'.$supplier->id,
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string|max:50',
            'npwp' => 'nullable|string|max:50',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $supplier->update($validated);

        return redirect()->route('master.supplier.index')
            ->with('success', 'Data supplier berhasil diupdate');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('master.supplier.index')
            ->with('success', 'Data supplier berhasil dihapus');
    }
}
