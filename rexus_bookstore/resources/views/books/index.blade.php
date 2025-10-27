@extends('layouts.web')

@section('content')
<div class="container flex-grow-1 p-3">
    <h3 class="mb-3">Daftar Buku</h3>

    <!-- Form Pencarian & PerPage -->
    <form method="GET" action="{{ route('books.index') }}" class="mb-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <label for="perPage" class="me-2 fw-semibold">Show</label>
            <select name="perPage" id="perPage" class="form-select form-select-sm me-2" style="width: auto;" onchange="this.form.submit()">
                @foreach([5, 10, 25, 50, 100] as $size)
                    <option value="{{ $size }}" {{ (request('perPage', 5) == $size) ? 'selected' : '' }}>
                        {{ $size }}
                    </option>
                @endforeach
            </select>
            <span>entries</span>
        </div>

        <div class="input-group" style="width: 300px;">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari judul buku..." class="form-control">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>

    <!-- Tombol Tambah Buku -->
    <a href="{{ route('books.create') }}" class="btn btn-success mb-3">+ Tambah Buku</a>

    <!-- Tabel Buku -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Kategori</th>
                    <th>Penerbit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>
                            @if ($book->cover)
                                <img src="{{ asset('storage/covers/' . $book->cover) }}" alt="Cover" width="60" height="80" class="rounded shadow-sm">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->year }}</td>
                        <td>Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                        <td>{{ $book->stock }}</td>
                        <td>{{ $book->category->name ?? '-' }}</td>
                        <td>{{ $book->publisher->name ?? '-' }}</td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <!-- Tombol Edit -->
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning me-1" title="Edit Buku">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <!-- Tombol Delete diarahkan ke halaman delete.blade.php -->
                                <a href="{{ route('books.delete', $book) }}" class="btn btn-sm btn-danger" title="Hapus Buku">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">Tidak ada data buku</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $books->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
