<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    public function index()
    {
        $pengaduan = Pengaduan::where('id_user', Auth::user()->id_user)->orderBy('id_pengaduan','asc')->get();
        return view('masyarakat.pengaduan-index', compact('pengaduan'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('masyarakat.pengaduan-create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'judul_laporan' => 'required|string|max:150',
            'isi_laporan' => 'required|string',
            'lokasi' => 'nullable|string|max:160',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        // Handle foto upload robustly
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            if ($file->isValid()) {
                try {
                    // store in public disk under pengaduan/ subfolder
                    $path = $file->store('pengaduan', 'public');
                    $data['foto'] = $path;
                } catch (\Exception $e) {
                    return back()->withErrors(['foto' => 'Gagal mengunggah foto: '.$e->getMessage()])->withInput();
                }
            } else {
                return back()->withErrors(['foto' => 'File foto tidak valid atau terputus saat upload'])->withInput();
            }
        }

        $data['id_user'] = Auth::user()->id_user;
        $data['status'] = 'baru';
        $data['dilihat_admin'] = 'tidak';

        Pengaduan::create($data);

        return redirect()->route('pengaduan.index')->with('success','Pengaduan berhasil dikirim');
    }

    public function show(Pengaduan $pengaduan)
    {
        // pastikan pemilik
        if ($pengaduan->id_user !== Auth::user()->id_user && Auth::user()->role !== 'admin' && Auth::user()->role !== 'petugas') {
            abort(403);
        }
        return view('masyarakat.pengaduan-show', compact('pengaduan'));
    }

    public function destroy(Pengaduan $pengaduan)
    {
        // hanya pemilik dan status masih 'baru' (belum diproses)
        if ($pengaduan->id_user !== Auth::user()->id_user) abort(403);
        if ($pengaduan->status !== 'baru') {
            return back()->with('error','Tidak bisa menghapus pengaduan yang sudah diproses');
        }

        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }

        $pengaduan->delete();
        return redirect()->route('pengaduan.index')->with('success','Pengaduan dihapus');
    }
}
