@extends('layouts.web')

@section('content')
<div class="container py-4">
    <h3>Tambah Penerbit</h3>
    <form action="{{ route('publishers.store') }}" method="POST">
        @csrf
        @include('publishers.partials.form')
        <button class="btn btn-success mt-3">
            <i class="bi bi-save"></i> Simpan
        </button>
        <a href="{{ route('publishers.index') }}" class="btn btn-secondary mt-3">
            <i class="bi bi-arrow-left"></i> Batal
        </a>
    </form>
</div>
@endsection
