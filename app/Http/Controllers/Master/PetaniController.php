<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Petani;
use App\Services\CodeGeneratorService;
use Illuminate\Http\Request;

class PetaniController extends Controller
{
    public function __construct(
        protected CodeGeneratorService $codeGenerator
    ) {}

    public function index(Request $request)
    {
        $query = Petani::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode', 'like', "%{$request->search}%")
                    ->orWhere('nama', 'like', "%{$request->search}%")
                    ->orWhere('no_hp', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $petanis = $query->latest()->paginate(10)->withQueryString();

        return view('master.petani.index', compact('petanis'));
    }

    public function create()
    {
        $kode = $this->codeGenerator->generatePetaniCode();

        return view('master.petani.create', compact('kode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:petanis,kode',
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Petani::create($validated);

        return redirect()->route('master.petani.index')
            ->with('success', 'Data petani berhasil ditambahkan');
    }

    public function show(Petani $petani)
    {
        $petani->load(['krosokHarvests', 'payables']);

        return view('master.petani.show', compact('petani'));
    }

    public function edit(Petani $petani)
    {
        return view('master.petani.edit', compact('petani'));
    }

    public function update(Request $request, Petani $petani)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:petanis,kode,'.$petani->id,
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $petani->update($validated);

        return redirect()->route('master.petani.index')
            ->with('success', 'Data petani berhasil diupdate');
    }

    public function destroy(Petani $petani)
    {
        $petani->delete();

        return redirect()->route('master.petani.index')
            ->with('success', 'Data petani berhasil dihapus');
    }
}
