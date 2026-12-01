<?php
namespace App\Http\Controllers;
use App\Http\Requests\SimpanBukuRequest;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::orderBy('judul')->orderBy('id')->paginate(5);
        return view('buku.index', compact('buku'));
    }
    public function create()
    {
        return view('buku.create', ['buku' => new Buku()]);
    }
    public function store(SimpanBukuRequest $request)
    {
        Buku::create($request->validated());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }
    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }
    public function update(SimpanBukuRequest $request, Buku $buku)
    {
        $buku->update($request->validated());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }
    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}