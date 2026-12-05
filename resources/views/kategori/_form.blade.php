@include('partials.input', ['name' => 'nama', 'label' => 'Nama Kategori', 'value' => $kategori->nama, 'required' => true])
<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
@include('partials.tombol-form', ['kembali' => route('kategori.index')])
