<div class="row">
    <div class="col-md-6 mb-3">
        <label for="anggota_id" class="form-label">Anggota</label>
        <select id="anggota_id" name="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
            <option value="">-- Pilih Anggota --</option>
            @foreach ($anggota as $a)
                <option value="{{ $a->id }}" @selected(old('anggota_id', $peminjaman->anggota_id) == $a->id)>{{ $a->kode_anggota }} - {{ $a->nama }}</option>
            @endforeach
        </select>
        @error('anggota_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="buku_id" class="form-label">Buku</label>
        <select id="buku_id" name="buku_id" class="form-select @error('buku_id') is-invalid @enderror" required>
            <option value="">-- Pilih Buku --</option>
            @foreach ($buku as $b)
                <option value="{{ $b->id }}" @selected(old('buku_id', $peminjaman->buku_id) == $b->id)>{{ $b->judul }}</option>
            @endforeach
        </select>
        @error('buku_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="row">
    <div class="col-md-4">@include('partials.input', ['name' => 'tanggal_pinjam', 'label' => 'Tanggal Pinjam', 'type' => 'date', 'value' => $peminjaman->tanggal_pinjam?->format('Y-m-d'), 'required' => true])</div>
    <div class="col-md-4">@include('partials.input', ['name' => 'tanggal_kembali', 'label' => 'Tanggal Kembali', 'type' => 'date', 'value' => $peminjaman->tanggal_kembali?->format('Y-m-d')])</div>
    <div class="col-md-4 mb-3">
        <label for="status" class="form-label">Status</label>
        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (['dipinjam' => 'Dipinjam', 'dikembalikan' => 'Dikembalikan'] as $val => $label)
                <option value="{{ $val }}" @selected(old('status', $peminjaman->status) === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
@include('partials.tombol-form', ['kembali' => route('peminjaman.index')])
