<div class="mb-3">
    <label>Nama Penerbit</label>
    <input 
        type="text" 
        name="name" 
        class="form-control" 
        value="{{ old('name', $publisher->name ?? '') }}" 
        required
    >
</div>

<div class="mb-3">
    <label>Kota</label>
    <input 
        type="text" 
        name="city" 
        class="form-control" 
        value="{{ old('city', $publisher->city ?? '') }}"
    >
</div>

<div class="mb-3">
    <label>Provinsi</label>
    <input 
        type="text" 
        name="state" 
        class="form-control" 
        value="{{ old('state', $publisher->state ?? '') }}"
    >
</div>

<div class="mb-3">
    <label>Alamat</label>
    <textarea 
        name="address" 
        class="form-control" 
        rows="3"
    >{{ old('address', $publisher->address ?? '') }}</textarea>
</div>
