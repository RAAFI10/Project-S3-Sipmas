@extends('layout.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Welcome Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Admin</h2>
        <p class="text-gray-600">Kelola sistem SIPMAS dengan efisien. Akses semua fitur administrasi di sini.</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-blue-500 text-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-12 h-12 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-xl font-semibold mb-2">Total Pengaduan</h3>
            <p class="text-2xl font-bold">{{ $total_pengaduan ?? 0 }}</p>
        </div>
        <div class="bg-green-500 text-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-12 h-12 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-xl font-semibold mb-2">Diselesaikan</h3>
            <p class="text-2xl font-bold">{{ $pengaduan_selesai ?? 0 }}</p>
        </div>
        <div class="bg-yellow-500 text-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-12 h-12 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-xl font-semibold mb-2">Dalam Proses</h3>
            <p class="text-2xl font-bold">{{ $pengaduan_proses ?? 0 }}</p>
        </div>
        <div class="bg-purple-500 text-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-12 h-12 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
            </svg>
            <h3 class="text-xl font-semibold mb-2">Total User</h3>
            <p class="text-2xl font-bold">{{ $total_user ?? 0 }}</p>
        </div>
    </div>

    <!-- Management Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <a href="{{ route('admin.users.index') }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-200">
            <svg class="w-12 h-12 mx-auto mb-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-800">Kelola User</h3>
            <p class="text-gray-600 text-sm">Tambah, edit, hapus user</p>
        </a>
        <a href="{{ route('kategori.index') }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-200">
            <svg class="w-12 h-12 mx-auto mb-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-800">Kelola Kategori</h3>
            <p class="text-gray-600 text-sm">Atur kategori pengaduan</p>
        </a>
        <a href="{{ route('admin.pengaduan') }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-200">
            <svg class="w-12 h-12 mx-auto mb-4 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-800">Semua Pengaduan</h3>
            <p class="text-gray-600 text-sm">Lihat semua laporan</p>
        </a>
        <a href="{{ route('export.pdf') }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-200">
            <svg class="w-12 h-12 mx-auto mb-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-800">Export PDF</h3>
            <p class="text-gray-600 text-sm">Unduh laporan PDF</p>
        </a>
    </div>

    <!-- Recent Activities or Summary -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">Ringkasan Sistem</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Pengaduan Terbaru</h4>
                <ul class="space-y-2">
                    @forelse($recent_pengaduan ?? [] as $pengaduan)
                        <li class="flex justify-between items-center border-b border-gray-200 pb-2">
                            <a href="{{ route('admin.pengaduan.show', $pengaduan->id_pengaduan) }}" class="text-blue-600 hover:text-blue-800 hover:underline flex-1">
                                {{ $pengaduan->judul_laporan }}
                            </a>
                            <span class="px-2 py-1 rounded-full text-xs font-medium ml-2
                                @if($pengaduan->status === 'baru') bg-blue-100 text-blue-800
                                @elseif($pengaduan->status === 'diproses') bg-yellow-100 text-yellow-800
                                @elseif($pengaduan->status === 'selesai') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $pengaduan->status }}
                            </span>
                        </li>
                    @empty
                        <li class="text-gray-500">Tidak ada pengaduan terbaru.</li>
                    @endforelse
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-semibold text-gray-800 mb-4">User Terbaru</h4>
                <ul class="space-y-2">
                    @forelse($recent_users ?? [] as $user)
                        <li class="flex justify-between items-center border-b border-gray-200 pb-2">
                            <span class="text-gray-700">{{ $user->nama }}</span>
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">{{ $user->role }}</span>
                        </li>
                    @empty
                        <li class="text-gray-500">Tidak ada user terbaru.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
