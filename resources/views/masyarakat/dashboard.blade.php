@extends('layout.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Welcome Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Saya</h2>
        <p class="text-gray-600">Selamat datang di dashboard Anda. Kelola pengaduan Anda dengan mudah.</p>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-blue-500 text-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-12 h-12 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-xl font-semibold mb-2">Total Pengaduan</h3>
            <p class="text-2xl font-bold">{{ $laporan_saya->count() }}</p>
        </div>
        <div class="bg-green-500 text-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-12 h-12 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-xl font-semibold mb-2">Diselesaikan</h3>
            <p class="text-2xl font-bold">{{ $laporan_saya->where('status', 'selesai')->count() }}</p>
        </div>
        <div class="bg-yellow-500 text-white rounded-lg shadow-md p-6 text-center">
            <svg class="w-12 h-12 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="text-xl font-semibold mb-2">Dalam Proses</h3>
            <p class="text-2xl font-bold">{{ $laporan_saya->where('status', 'diproses')->count() }}</p>
        </div>
    </div>

    <!-- Create New Complaint Button -->
    <div class="mb-8">
        <a href="{{ route('pengaduan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg shadow-md inline-flex items-center transition duration-200">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
            </svg>
            Buat Pengaduan Baru
        </a>
    </div>

    <!-- Complaints List -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">Pengaduan Saya</h3>
        @forelse($laporan_saya as $laporan)
            <div class="border border-gray-200 rounded-lg p-4 mb-4 hover:shadow-md transition duration-200">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="text-lg font-semibold text-gray-800">{{ $laporan->judul_laporan }}</h4>
                    <span class="px-3 py-1 rounded-full text-sm font-medium
                        @if($laporan->status === 'baru') bg-blue-100 text-blue-800
                        @elseif($laporan->status === 'diproses') bg-yellow-100 text-yellow-800
                        @elseif($laporan->status === 'selesai') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ $laporan->status }}
                    </span>
                </div>
                <p class="text-gray-600 mb-2"><strong>Kategori:</strong> {{ $laporan->kategori->nama_kategori ?? '-' }}</p>
                <p class="text-gray-500 text-sm mb-4"><strong>Dibuat:</strong> {{ \Carbon\Carbon::parse($laporan->tanggal_pengaduan)->format('d-m-Y H:i') }}</p>
                <div class="flex space-x-4">
                    <a href="{{ route('pengaduan.show', $laporan->id_pengaduan) }}" class="text-blue-600 hover:text-blue-800 font-medium">Lihat Detail</a>
                    @if($laporan->status === 'baru')
                        <form action="{{ route('pengaduan.destroy', $laporan->id_pengaduan) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus pengaduan?')" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm4 0a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                </svg>
                <p class="text-gray-500 text-lg mb-4">Belum ada pengaduan.</p>
                <a href="{{ route('pengaduan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">Buat Sekarang</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
