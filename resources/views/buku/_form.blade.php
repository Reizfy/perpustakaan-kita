<div class="mb-3">
    <label for="kategori_id" class="form-label">Kategori</label>
    <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach ($kategori as $k)
            <option value="{{ $k->id }}" @selected(old('kategori_id', $buku->kategori_id) == $k->id)>{{ $k->nama }}</option>
        @endforeach
    </select>
    @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
@include('partials.input', ['name' => 'judul', 'label' => 'Judul', 'value' => $buku->judul, 'required' => true])
@include('partials.input', ['name' => 'penulis', 'label' => 'Penulis', 'value' => $buku->penulis, 'required' => true])
@include('partials.input', ['name' => 'penerbit', 'label' => 'Penerbit', 'value' => $buku->penerbit])
<div class="row">
    <div class="col-md-4">@include('partials.input', ['name' => 'tahun_terbit', 'label' => 'Tahun Terbit', 'type' => 'number', 'value' => $buku->tahun_terbit])</div>
    <div class="col-md-4">@include('partials.input', ['name' => 'isbn', 'label' => 'ISBN', 'value' => $buku->isbn])</div>
    <div class="col-md-4">@include('partials.input', ['name' => 'stok', 'label' => 'Stok', 'type' => 'number', 'value' => $buku->stok ?? 0, 'required' => true])</div>
</div>
@include('partials.tombol-form', ['kembali' => route('buku.index')])
