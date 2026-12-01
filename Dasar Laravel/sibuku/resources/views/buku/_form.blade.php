@csrf
<label for="kode">Kode (minimal satu huruf dan satu angka; tanda hubung boleh digunakan)</label>
<input class="field" id="kode" name="kode" maxlength="20" required value="{{ old('kode', $buku->kode) }}">
<label for="judul">Judul</label>
<input class="field" id="judul" name="judul" maxlength="150" required value="{{ old('judul', $buku->judul) }}">
<label for="penulis">Penulis</label>
<input class="field" id="penulis" name="penulis" maxlength="100" required value="{{ old('penulis', $buku->penulis) }}">
<label for="kategori">Kategori</label>
<select class="field" id="kategori" name="kategori" required>
    <option value="">Pilih kategori</option>
    @foreach (\App\Models\Buku::KATEGORI as $pilihan)
        <option value="{{ $pilihan }}" @selected(old('kategori', $buku->kategori) === $pilihan)>{{ $pilihan }}</option>
    @endforeach
</select>
<label for="tahun">Tahun terbit (1900 sampai {{ date('Y') + 1 }})</label>
<input class="field" id="tahun" name="tahun" type="number" min="1900" max="{{ date('Y') + 1 }}" required value="{{ old('tahun', $buku->tahun) }}">
<label for="stok">Stok (0–99999)</label>
<input class="field" id="stok" name="stok" type="number" min="0" max="99999" required value="{{ old('stok', $buku->stok ?? 0) }}">
<p><button>{{ $buku->exists ? 'Perbarui' : 'Simpan' }}</button> <a href="{{ route('buku.index') }}">Batal</a></p>