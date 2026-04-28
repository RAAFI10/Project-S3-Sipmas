<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MasyarakatController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total' => Pengaduan::where('id_user', Auth::user()->id_user)->count(),
            'baru' => Pengaduan::where('id_user', Auth::user()->id_user)->where('status','baru')->count(),
            'diproses' => Pengaduan::where('id_user', Auth::user()->id_user)->where('status','diproses')->count(),
            'selesai' => Pengaduan::where('id_user', Auth::user()->id_user)->where('status','selesai')->count(),
        ];
        $laporan_saya = Pengaduan::where('id_user', Auth::user()->id_user)->orderBy('id_pengaduan','asc')->get();
        return view('masyarakat.dashboard', compact('stats', 'laporan_saya'));
    }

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
            'judul_pengaduan' => 'required|string|max:200',
            'isi_pengaduan' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pengaduan', 'public');
        }

        $data['id_user'] = Auth::user()->id_user;
        $data['status'] = 'baru';

        Pengaduan::create($data);
        return redirect()->route('pengaduan.index')->with('success','Pengaduan berhasil dibuat');
    }

    public function show(Pengaduan $pengaduan)
    {
        // Cek apakah pengaduan milik user yang login
        if ($pengaduan->id_user !== Auth::user()->id_user) {
            return back()->with('error','Anda tidak berhak mengakses pengaduan ini');
        }

        $tanggapan = $pengaduan->tanggapan()->with('user')->latest()->get();
        return view('masyarakat.pengaduan-show', compact('pengaduan', 'tanggapan'));
    }

    public function destroy(Pengaduan $pengaduan)
    {
        // Cek apakah pengaduan milik user yang login
        if ($pengaduan->id_user !== Auth::user()->id_user) {
            return back()->with('error','Anda tidak berhak menghapus pengaduan ini');
        }

        // Hapus foto jika ada
        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }

        $pengaduan->delete();
        return redirect()->route('pengaduan.index')->with('success','Pengaduan berhasil dihapus');
    }
}

