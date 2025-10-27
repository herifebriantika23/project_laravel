@extends('layouts.web')

@section('content')
<div class="container py-4">
    <h3>Edit Kategori</h3>
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        @include('categories.partials.form', ['category' => $category])
        <button class="btn btn-primary mt-3">
            <i class="bi bi-save"></i> Update
        </button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary mt-3">
            <i class="bi bi-arrow-left"></i> Batal
        </a>
    </form>
</div>
@endsection
