<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Support\Facades\Auth;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $laporan_masuk = Pengaduan::where('status','baru')->count();
        $laporan_ditanggapi = Pengaduan::where('status','selesai')->count();
        $laporan_proses = Pengaduan::where('status','diproses')->count();

        // Get recent complaints for officers to work on
        $recent_pengaduan = Pengaduan::with(['user', 'kategori'])
            ->orderBy('tanggal_pengaduan', 'desc')
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact('laporan_masuk', 'laporan_ditanggapi', 'laporan_proses', 'recent_pengaduan'));
    }

    public function index()
    {
        // semua pengaduan (atau jika ada field id_petugas, filter)
        $pengaduan = Pengaduan::orderBy('id_pengaduan','asc')->get();
        return view('petugas.pengaduan-index', compact('pengaduan'));
    }

    public function show(Pengaduan $pengaduan)
    {
        // jika Anda menggunakan assign ke petugas: cek id_petugas === Auth::id()
        return view('petugas.pengaduan-show', compact('pengaduan'));
    }

    public function beriTanggapan(Request $request, Pengaduan $pengaduan)
    {
        $request->validate(['isi_tanggapan' => 'required|string']);

        Tanggapan::create([
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'id_user' => Auth::user()->id_user,
            'isi_tanggapan' => $request->isi_tanggapan,
        ]);

        // set status menjadi diproses jika belum
        if ($pengaduan->status === 'baru') {
            $pengaduan->update(['status' => 'diproses']);
        }

        return back()->with('success','Tanggapan dan status berhasil');
    }

    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $request->validate(['status' => 'required|in:baru,diproses,selesai']);
        $pengaduan->update(['status' => $request->status]);
        return redirect()->route('petugas.pengaduan.index')->with('success','Status diperbarui');
    }

    public function riwayatTanggapan()
    {
        $tanggapan = Tanggapan::where('id_user', Auth::user()->id_user)->orderBy('id_tanggapan','asc')->get();
        return view('petugas.tanggapan-riwayat', compact('tanggapan'));
    }
}
