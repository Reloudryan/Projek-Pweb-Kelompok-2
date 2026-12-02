<?php

namespace App\Http\Controllers;

use App\Models\PaketWisata;
use Illuminate\Http\Request;

class PaketWisataController extends Controller
{
    public function index()
    {
        $paketWisata = PaketWisata::latest()->paginate(10);

        return view('paketwisata.index', compact('paketWisata'));
    }

    public function create()
    {
        return view('paketwisata.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'durasi' => 'required|integer|min:1',
        ]);

        PaketWisata::create($validated);

        return redirect()->route('paketwisata.index')
            ->with('success', 'Paket wisata berhasil ditambahkan.');
    }

    public function show(PaketWisata $paketwisata)
    {
        return redirect()->route('paketwisata.edit', $paketwisata);
    }

    public function edit(PaketWisata $paketwisata)
    {
        return view('paketwisata.edit', compact('paketwisata'));
    }

    public function update(Request $request, PaketWisata $paketwisata)
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'durasi' => 'required|integer|min:1',
        ]);

        $paketwisata->update($validated);

        return redirect()->route('paketwisata.index')
            ->with('success', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy(PaketWisata $paketwisata)
    {
        $paketwisata->delete();

        return redirect()->route('paketwisata.index')
            ->with('success', 'Paket wisata berhasil dihapus.');
    }
}
