@extends('layouts.web')

@section('content')
<div class="container d-flex justify-content-center align-items-center py-5">
    <div class="card w-50 shadow-sm">
        <div class="card-body text-center">
            <h4 class="text-danger mb-3">Konfirmasi Hapus Penerbit</h4>
            <p>Apakah Anda yakin ingin menghapus penerbit <strong>{{ $publisher->name }}</strong>?</p>

            <form action="{{ route('publishers.destroy', $publisher) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger me-2">
                    <i class="bi bi-trash"></i> Hapus
                </button>
            </form>

            <a href="{{ route('publishers.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Batal
            </a>
        </div>
    </div>
</div>
@endsection
