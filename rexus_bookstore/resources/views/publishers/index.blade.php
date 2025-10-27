@extends('layouts.web')

@section('content')
<div class="container p-3 flex-grow-1">
    <h3 class="mb-3">Daftar Penerbit</h3>

    <!-- Form Pencarian & Per Page -->
    <form method="GET" action="{{ route('publishers.index') }}" class="mb-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <label for="perPage" class="me-2 fw-semibold">Show</label>
            <select name="perPage" id="perPage" class="form-select form-select-sm me-2" style="width: auto;" onchange="this.form.submit()">
                @foreach([5, 10, 25, 50] as $size)
                    <option value="{{ $size }}" {{ (request('perPage', 5) == $size) ? 'selected' : '' }}>
                        {{ $size }}
                    </option>
                @endforeach
            </select>
            <span>entries</span>
        </div>

        <div class="input-group" style="width: 300px;">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama / kota / provinsi..." class="form-control">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>

    <!-- Tombol Tambah -->
    <a href="{{ route('publishers.create') }}" class="btn btn-success mb-3">+ Tambah Penerbit</a>

    <!-- Tabel Data -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>Nama Penerbit</th>
                    <th>Kota</th>
                    <th>Provinsi</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($publishers as $publisher)
                    <tr>
                        <td>{{ $publisher->name }}</td>
                        <td>{{ $publisher->city ?? '-' }}</td>
                        <td>{{ $publisher->state ?? '-' }}</td>
                        <td>{{ $publisher->address ?? '-' }}</td>
                        <td>
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('publishers.edit', $publisher) }}" class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('publishers.delete', $publisher) }}" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data penerbit.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $publishers->appends(request()->query())->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
