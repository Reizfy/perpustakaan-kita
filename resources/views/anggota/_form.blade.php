<div class="row">
    <div class="col-md-4">@include('partials.input', ['name' => 'kode_anggota', 'label' => 'Kode Anggota', 'value' => $anggota->kode_anggota, 'required' => true])</div>
    <div class="col-md-8">@include('partials.input', ['name' => 'nama', 'label' => 'Nama Lengkap', 'value' => $anggota->nama, 'required' => true])</div>
</div>
<div class="row">
    <div class="col-md-6">@include('partials.input', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $anggota->email, 'required' => true])</div>
    <div class="col-md-6">@include('partials.input', ['name' => 'no_hp', 'label' => 'No. HP', 'value' => $anggota->no_hp, 'required' => true])</div>
</div>
<div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <textarea id="alamat" name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $anggota->alamat) }}</textarea>
    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
@include('partials.tombol-form', ['kembali' => route('anggota.index')])
