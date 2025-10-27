<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    /**
     * Tampilkan daftar penerbit dengan pencarian & pagination dinamis.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('perPage', 5); // Default tampil 5 data per halaman

        $publishers = Publisher::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('city', 'like', "%{$search}%")
                      ->orWhere('state', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate($perPage)
            ->appends(['search' => $search, 'perPage' => $perPage]); // Menjaga query tetap aktif di pagination

        return view('publishers.index', compact('publishers', 'search'));
    }

    /**
     * Tampilkan form tambah penerbit.
     */
    public function create()
    {
        return view('publishers.create');
    }

    /**
     * Simpan data penerbit baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
        ]);

        Publisher::create($validated);

        return redirect()
            ->route('publishers.index')
            ->with('success', 'Penerbit berhasil ditambahkan');
    }

    /**
     * Tampilkan form edit penerbit.
     */
    public function edit(Publisher $publisher)
    {
        return view('publishers.update', compact('publisher'));
    }

    /**
     * Update data penerbit.
     */
    public function update(Request $request, Publisher $publisher)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:255',
        ]);

        $publisher->update($validated);

        return redirect()
            ->route('publishers.index')
            ->with('success', 'Data penerbit berhasil diperbarui');
    }

    /**
     * Tampilkan halaman konfirmasi hapus penerbit.
     */
    public function delete(Publisher $publisher)
    {
        return view('publishers.delete', compact('publisher'));
    }

    /**
     * Hapus data penerbit.
     */
    public function destroy(Publisher $publisher)
    {
        $publisher->delete();

        return redirect()
            ->route('publishers.index')
            ->with('success', 'Penerbit berhasil dihapus');
    }
}
