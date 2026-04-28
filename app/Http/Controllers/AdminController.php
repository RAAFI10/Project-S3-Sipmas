<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $total_pengaduan = Pengaduan::count();
        $pengaduan_selesai = Pengaduan::where('status','selesai')->count();
        $pengaduan_proses = Pengaduan::where('status','diproses')->count();
        $total_user = User::count();

        $recent_pengaduan = Pengaduan::orderBy('tanggal_pengaduan', 'desc')->take(5)->get();
        $recent_users = User::orderBy('w_dibuat', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'total_pengaduan',
            'pengaduan_selesai',
            'pengaduan_proses',
            'total_user',
            'recent_pengaduan',
            'recent_users'
        ));
    }

    // ----- User management -----
    public function index()
    {
        $users = User::orderBy('id_user','asc')->get();
        return view('admin.user-index', compact('users'));
    }

    public function create()
    {
        return view('admin.user-create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:user,email',
            'password' => 'required|string|confirmed|min:6',
            'role' => 'required|in:admin,petugas,masyarakat',
        ]);

        User::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return redirect()->route('admin.users.index')->with('success','User berhasil dibuat');
    }

    public function edit(User $user)
    {
        return view('admin.user-edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:user,email,'.$user->id_user.',id_user',
            'role' => 'required|in:admin,petugas,masyarakat',
        ]);

        $user->update($data);
        return redirect()->route('admin.users.index')->with('success','User diperbarui');
    }

    public function destroy(User $user)
    {
        // opsional: jangan hapus diri sendiri
        if (auth()->user()->id_user === $user->id_user) {
            return back()->with('error','Tidak dapat menghapus akun yang sedang login');
        }

        $user->delete();
        return back()->with('success','User dihapus');
    }

    public function resetPassword(User $user)
    {
        // Set password to 'password123' (admin can change it after)
        $user->password = 'password123';
        $user->save();
        return back()->with('success','Password user '.$user->email.' direset ke "password123"');
    }

    // ----- Kategori management -----
    public function kategori()
    {
        $kategori = Kategori::all();
        return view('admin.kategori-index', compact('kategori'));
    }

    public function storeKategori(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100'
        ]);

        Kategori::create($data);
        return back()->with('success','Kategori ditambahkan');
    }

    public function updateKategori(Request $request, Kategori $kategori)
    {
        $data = $request->validate(['nama_kategori' => 'required|string|max:100']);
        $kategori->update($data);
        return back()->with('success','Kategori diperbarui');
    }

    public function destroyKategori(Kategori $kategori)
    {
        $kategori->delete();
        return back()->with('success','Kategori dihapus');
    }

    // ----- Pengaduan management -----
    public function listPengaduan()
    {
        $pengaduan = Pengaduan::with(['user','kategori'])->orderBy('id_pengaduan','asc')->get();
        return view('admin.pengaduan-index', compact('pengaduan'));
    }

    public function showPengaduan(Pengaduan $pengaduan)
    {
        // Mark as seen by admin when viewing
        if ($pengaduan->dilihat_admin === 'tidak') {
            $pengaduan->update(['dilihat_admin' => 'ya']);
        }
        return view('admin.pengaduan-show', compact('pengaduan'));
    }

    public function updateStatusPengaduan(Request $request, Pengaduan $pengaduan)
    {
        $request->validate(['status' => 'required|in:baru,diproses,selesai']);
        $pengaduan->update(['status' => $request->status]);
        return back()->with('success','Status pengaduan diperbarui');
    }

    public function markAsSeen(Pengaduan $pengaduan)
    {
        $pengaduan->update(['dilihat_admin' => 'ya']);
        return back()->with('success','Pengaduan telah ditandai sebagai sudah dilihat');
    }

    public function destroyPengaduan(Pengaduan $pengaduan)
    {
        if ($pengaduan->foto) {
            Storage::disk('public')->delete($pengaduan->foto);
        }
        $pengaduan->delete();
        return back()->with('success','Pengaduan dihapus');
    }
}
