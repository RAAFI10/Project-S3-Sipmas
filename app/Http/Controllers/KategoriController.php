<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::orderBy('id_kategori','asc')->get();
        return view('admin.kategori-index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori-create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100'
        ]);

        Kategori::create($data);
        return redirect()->route('kategori.index')->with('success','Kategori ditambahkan');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori-edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate(['nama_kategori' => 'required|string|max:100']);
        $kategori->update($data);
        return redirect()->route('kategori.index')->with('success','Kategori diperbarui');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success','Kategori dihapus');
    }
}
