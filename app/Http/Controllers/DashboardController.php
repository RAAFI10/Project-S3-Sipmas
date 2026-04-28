<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $stats = [
                'total' => Pengaduan::count(),
                'baru' => Pengaduan::where('status','baru')->count(),
                'diproses' => Pengaduan::where('status','diproses')->count(),
                'selesai' => Pengaduan::where('status','selesai')->count(),
            ];
            return view('admin.dashboard', compact('stats'));
        }

        if ($user->role === 'petugas') {
            $stats = [
                'baru' => Pengaduan::where('status','baru')->count(),
                'diproses' => Pengaduan::where('status','diproses')->count(),
                'selesai' => Pengaduan::where('status','selesai')->count(),
            ];
            return view('petugas.dashboard', compact('stats'));
        }

        $laporan_saya = Pengaduan::where('id_user', $user->id_user)->orderBy('id_pengaduan','asc')->get();
        return view('masyarakat.dashboard', compact('laporan_saya'));
    }
}
