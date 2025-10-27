@extends('layouts.web')

@section('content')
<div class="container p-3 flex-grow-1">
    <h3 class="mb-3">Daftar Kategori</h3>

    <!-- Form Pencarian & Per Page -->
    <form method="GET" action="{{ route('categories.index') }}" class="mb-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <label for="perPage" class="me-2 fw-semibold">Show</label>
            <select name="per_page" id="perPage" class="form-select form-select-sm me-2" style="width: auto;" onchange="this.form.submit()">
                @foreach([5, 10, 25, 50] as $size)
                    <option value="{{ $size }}" {{ (request('per_page', 5) == $size) ? 'selected' : '' }}>
                        {{ $size }}
                    </option>
                @endforeach
            </select>
            <span>entries</span>
        </div>

        <div class="input-group" style="width: 300px;">
            <input 
                type="text" 
                name="search" 
                value="{{ $search ?? '' }}" 
                placeholder="Cari kategori..." 
                class="form-control"
            >
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-search"></i> Cari
            </button>
        </div>
    </form>

    <!-- Tombol Tambah -->
    <a href="{{ route('categories.create') }}" class="btn btn-success mb-3">+ Tambah Kategori</a>

    <!-- Tabel Data -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description ?? '-' }}</td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <!-- Tombol Edit -->
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <!-- Tombol Delete diarahkan ke halaman konfirmasi -->
                                <a href="{{ route('categories.delete', $category) }}" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $categories->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

