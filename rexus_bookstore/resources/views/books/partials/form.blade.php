<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $book->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Penulis</label>
    <input type="text" name="author" class="form-control" value="{{ old('author', $book->author ?? '') }}" required>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label>Tahun</label>
        <input type="number" name="year" class="form-control" value="{{ old('year', $book->year ?? '') }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label>Harga</label>
        <input type="number" name="price" class="form-control" value="{{ old('price', $book->price ?? '') }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label>Stok</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $book->stock ?? '') }}" required>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id', $book->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label>Penerbit</label>
        <select name="publisher_id" class="form-select" required>
            <option value="">-- Pilih Penerbit --</option>
            @foreach($publishers as $pub)
                <option value="{{ $pub->id }}" {{ old('publisher_id', $book->publisher_id ?? '') == $pub->id ? 'selected' : '' }}>
                    {{ $pub->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="mb-3">
    <label>Cover</label>
    <input type="file" name="cover" class="form-control">
    @if(!empty($book->cover))
        <img src="{{ asset('storage/' . $book->cover) }}" width="100" class="mt-2 rounded shadow-sm">
    @endif
</div>
