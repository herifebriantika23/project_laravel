<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * Tampilkan daftar buku dengan pencarian & pagination.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('perPage', 5);

        $books = Book::with(['category', 'publisher'])
            ->when($search, fn($query) =>
                $query->where('title', 'like', "%{$search}%")
            )
            ->paginate($perPage)
            ->appends(['search' => $search, 'perPage' => $perPage]);

        return view('books.index', compact('books', 'search', 'perPage'));
    }

    /**
     * Form tambah buku baru.
     */
    public function create()
    {
        $categories = Category::all();
        $publishers = Publisher::all();
        return view('books.create', compact('categories', 'publishers'));
    }

    /**
     * Simpan buku baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'author'        => 'required|string|max:255',
            'year'          => 'required|numeric',
            'price'         => 'nullable|numeric|min:0',
            'stock'         => 'nullable|integer|min:0',
            'category_id'   => 'required|exists:categories,id',
            'publisher_id'  => 'required|exists:publishers,id',
            'cover'         => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        // Upload cover jika ada
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Form edit buku.
     */
    public function edit(Book $book)
    {
        $categories = Category::all();
        $publishers = Publisher::all();
        return view('books.update', compact('book', 'categories', 'publishers'));
    }

    /**
     * Update data buku di database.
     */
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'author'        => 'required|string|max:255',
            'year'          => 'required|numeric',
            'price'         => 'nullable|numeric|min:0',
            'stock'         => 'nullable|integer|min:0',
            'category_id'   => 'required|exists:categories,id',
            'publisher_id'  => 'required|exists:publishers,id',
            'cover'         => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        // Ganti cover jika ada upload baru
        if ($request->hasFile('cover')) {
            if ($book->cover && Storage::disk('public')->exists($book->cover)) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Tampilkan halaman konfirmasi sebelum menghapus buku.
     */
    public function confirmDelete(Book $book)
    {
        return view('books.delete', compact('book'));
    }

    /**
     * Hapus buku dari database & hapus file cover jika ada.
     */
    public function destroy(Book $book)
    {
        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }
}


