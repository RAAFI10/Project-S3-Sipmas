@extends('layout.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Welcome Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Petugas</h2>
        <p class="text-gray-600">Kelola pengaduan masyarakat dengan tanggung jawab. Tanggapi laporan masuk dan berikan solusi.</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-blue-500 text-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-12 h-12 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-xl font-semibold mb-2">Laporan Masuk</h3>
            <p class="text-2xl font-bold">{{ $laporan_masuk ?? 0 }}</p>
        </div>
        <div class="bg-green-500 text-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-12 h-12 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-xl font-semibold mb-2">Ditanggapi</h3>
            <p class="text-2xl font-bold">{{ $laporan_ditanggapi ?? 0 }}</p>
        </div>
        <div class="bg-yellow-500 text-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-12 h-12 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-xl font-semibold mb-2">Dalam Proses</h3>
            <p class="text-2xl font-bold">{{ $laporan_proses ?? 0 }}</p>
        </div>
    </div>

    <!-- Management Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <a href="{{ url('petugas/pengaduan') }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-200">
            <svg class="w-12 h-12 mx-auto mb-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-800">Daftar Pengaduan</h3>
            <p class="text-gray-600 text-sm">Lihat dan tanggapi laporan</p>
        </a>
        <a href="{{ route('petugas.tanggapan.riwayat') }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-200">
            <svg class="w-12 h-12 mx-auto mb-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-lg font-semibold text-gray-800">Riwayat Tanggapan</h3>
            <p class="text-gray-600 text-sm">Lihat tanggapan sebelumnya</p>
        </a>
    </div>

    <!-- Recent Complaints -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">Pengaduan Terbaru</h3>
        @forelse($recent_pengaduan ?? [] as $pengaduan)
            <div class="border border-gray-200 rounded-lg p-4 mb-4 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="text-lg font-semibold text-gray-800">{{ $pengaduan->judul_laporan }}</h4>
                    <span class="px-3 py-1 rounded-full text-sm font-medium
                        @if($pengaduan->status === 'baru') bg-blue-100 text-blue-800
                        @elseif($pengaduan->status === 'diproses') bg-yellow-100 text-yellow-800
                        @elseif($pengaduan->status === 'selesai') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ $pengaduan->status }}
                    </span>
                </div>
                <p class="text-gray-600 mb-2"><strong>Kategori:</strong> {{ $pengaduan->kategori->nama_kategori ?? '-' }}</p>
                <p class="text-gray-600 mb-2"><strong>Pelapor:</strong> {{ $pengaduan->user->nama ?? 'Anonim' }}</p>
                <p class="text-gray-500 text-sm mb-4"><strong>Dibuat:</strong> {{ \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->format('d-m-Y H:i') }}</p>
                <div class="flex space-x-4">
                    <a href="{{ route('petugas.pengaduan.show', $pengaduan->id_pengaduan) }}" class="text-blue-600 hover:text-blue-800 font-medium">Lihat & Tanggapi</a>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm4 0a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-gray-500 text-lg mb-4">Tidak ada pengaduan terbaru.</p>
                <a href="{{ url('petugas/pengaduan') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">Lihat Semua</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
