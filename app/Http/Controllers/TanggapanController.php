<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tanggapan;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class TanggapanController extends Controller
{
    public function store(Request $request, $id_pengaduan)
    {
        $request->validate([
            'isi_tanggapan' => 'required|string'
        ]);

        $pengaduan = Pengaduan::findOrFail($id_pengaduan);

        // hak akses: petugas atau admin
        if (!in_array(Auth::user()->role, ['petugas','admin'])) abort(403);

        Tanggapan::create([
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'id_user' => Auth::user()->id_user,
            'isi_tanggapan' => $request->isi_tanggapan
        ]);

        // jika belum diproses, ubah jadi diproses
        if ($pengaduan->status === 'baru') {
            $pengaduan->update(['status' => 'diproses']);
        }

        return redirect()->route('petugas.pengaduan.index')->with('success','Tanggapan telah disimpan');
    }

    public function destroy($id_tanggapan)
    {
        $t = Tanggapan::findOrFail($id_tanggapan);

        // hanya pembuat tanggapan (petugas/admin) atau admin boleh hapus
        if ($t->id_user !== Auth::user()->id_user && Auth::user()->role !== 'admin') abort(403);

        $t->delete();
        return back()->with('success','Tanggapan dihapus');
    }
}
