@extends('layouts.app')
@section('title', 'Data Buku')
@section('content')
<section class="card"><h2>Data Buku</h2>
<p>{{ $buku->total() }} jenis buku ditemukan.</p>
<div class="table-wrap"><table><thead><tr>
    <th>Kode</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Tahun</th><th>Stok</th><th>Aksi</th>
</tr></thead><tbody>
@forelse ($buku as $item)
<tr>
    <td>{{ $item->kode }}</td><td>{{ $item->judul }}</td><td>{{ $item->penulis }}</td>
    <td>{{ $item->kategori }}</td><td>{{ $item->tahun }}</td>
    <td>{{ $item->stok }} @if ($item->stok === 0)(Habis)@endif</td>
    <td>
        <a href="{{ route('buku.edit', $item) }}">Edit</a>
        <form class="inline" method="POST" action="{{ route('buku.destroy', $item) }}"
              onsubmit="return confirm('Hapus buku ini?')">
            @csrf @method('DELETE')<button>Hapus</button>
        </form>
    </td>
</tr>
@empty
<tr><td colspan="7">Belum ada buku atau tidak ada hasil pencarian.</td></tr>
@endforelse
</tbody></table></div>
<nav class="pagination" aria-label="Halaman hasil">
    @if ($buku->previousPageUrl())<a href="{{ $buku->previousPageUrl() }}">Sebelumnya</a>@endif
    <span>Halaman {{ $buku->currentPage() }} dari {{ $buku->lastPage() }}</span>
    @if ($buku->nextPageUrl())<a href="{{ $buku->nextPageUrl() }}">Berikutnya</a>@endif
</nav>
</section>
@endsection