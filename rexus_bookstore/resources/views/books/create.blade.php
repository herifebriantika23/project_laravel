@extends('layouts.web')

@section('content')
<div class="container py-4">
    <h3>Tambah Buku</h3>
    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('books.partials.form')
        <button class="btn btn-success mt-3">Simpan</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary mt-3">Batal</a>
    </form>
</div>
@endsection