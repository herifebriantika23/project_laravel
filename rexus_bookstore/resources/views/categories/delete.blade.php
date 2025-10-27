@extends('layouts.web')

@section('content')
<div class="container d-flex justify-content-center align-items-center py-5">
    <div class="card w-50 shadow-sm">
        <div class="card-body text-center">
            <h4 class="text-danger mb-3">Konfirmasi Hapus Kategori</h4>
            <p>Apakah Anda yakin ingin menghapus kategori <strong>{{ $category->name }}</strong>?</p>

            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger me-2">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </form>

            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
        </div>
    </div>
</div>
@endsection
