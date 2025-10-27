@extends('layouts.web')

@section('content')
<div class="container py-4">
    <h3>Edit Penerbit</h3>
    <form action="{{ route('publishers.update', $publisher) }}" method="POST">
        @csrf
        @method('PUT')
        @include('publishers.partials.form', ['publisher' => $publisher])
        <button class="btn btn-primary mt-3">
            <i class="bi bi-pencil-square"></i> Update
        </button>
        <a href="{{ route('publishers.index') }}" class="btn btn-secondary mt-3">
            <i class="bi bi-arrow-left"></i> Batal
        </a>
    </form>
</div>
@endsection
