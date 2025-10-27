@extends('layouts.web')

@section('content')
<div class="container py-4">
    <h3>Edit Buku</h3>
    <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('books.partials.form', ['book' => $book])
        <button class="btn btn-primary mt-3">Update</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary mt-3">Batal</a>
    </form>
</div>
@endsection
