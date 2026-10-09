<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\CodeGeneratorService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(
        protected CodeGeneratorService $codeGenerator
    ) {}

    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode', 'like', "%{$request->search}%")
                    ->orWhere('nama', 'like', "%{$request->search}%")
                    ->orWhere('no_hp', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('master.customer.index', compact('customers'));
    }

    public function create()
    {
        $kode = $this->codeGenerator->generateCustomerCode();

        return view('master.customer.create', compact('kode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:customers,kode',
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'tipe' => 'required|in:umum,agen,distributor',
            'limit_utang' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Customer::create($validated);

        return redirect()->route('master.customer.index')
            ->with('success', 'Data customer berhasil ditambahkan');
    }

    public function show(Customer $customer)
    {
        $customer->load(['sales', 'receivables']);

        return view('master.customer.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('master.customer.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:customers,kode,'.$customer->id,
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'tipe' => 'required|in:umum,agen,distributor',
            'limit_utang' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $customer->update($validated);

        return redirect()->route('master.customer.index')
            ->with('success', 'Data customer berhasil diupdate');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('master.customer.index')
            ->with('success', 'Data customer berhasil dihapus');
    }
}
