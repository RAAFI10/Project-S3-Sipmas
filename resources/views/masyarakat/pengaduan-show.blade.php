@extends('layout.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-6 flex items-center">
            <svg class="w-8 h-8 mr-3 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            Detail Pengaduan
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Judul</label>
                    <p class="mt-1 text-lg text-gray-900">{{ $pengaduan->judul_laporan }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kategori</label>
                    <p class="mt-1 text-gray-900">{{ $pengaduan->kategori->nama_kategori ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Lokasi</label>
                    <p class="mt-1 text-gray-900">{{ $pengaduan->lokasi ?? '-' }}</p>
                </div>
            </div>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <span class="mt-1 px-3 py-1 rounded-full text-sm font-medium
                        @if($pengaduan->status === 'baru') bg-blue-100 text-blue-800
                        @elseif($pengaduan->status === 'diproses') bg-yellow-100 text-yellow-800
                        @elseif($pengaduan->status === 'selesai') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ $pengaduan->status }}
                    </span>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Dilihat Admin</label>
                    <span class="mt-1 px-3 py-1 rounded-full text-sm font-medium
                        @if($pengaduan->dilihat_admin === 'ya') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800
                        @endif">
                        {{ $pengaduan->dilihat_admin === 'ya' ? 'Sudah Dilihat' : 'Belum Dilihat' }}
                    </span>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tanggal Pengaduan</label>
                    <p class="mt-1 text-gray-900">{{ \Carbon\Carbon::parse($pengaduan->tanggal_pengaduan)->format('d-m-Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-sm font-medium text-gray-700 mb-2">Isi Laporan</label>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-gray-900 whitespace-pre-wrap">{{ $pengaduan->isi_laporan }}</p>
            </div>
        </div>

        @if($pengaduan->foto)
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Pendukung</label>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto pengaduan" class="max-w-full h-auto rounded-lg shadow-md">
                </div>
            </div>
        @endif

        <div>
            <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                <svg class="w-6 h-6 mr-2 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
                </svg>
                Tanggapan
            </h3>
            @forelse($pengaduan->tanggapan as $t)
                <div class="bg-gray-50 p-4 rounded-lg mb-4 border-l-4 border-blue-500">
                    <p class="text-gray-900 mb-2">{{ $t->isi_tanggapan }}</p>
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>Oleh: {{ $t->user->nama ?? 'Petugas' }}</span>
                        <span>{{ \Carbon\Carbon::parse($t->tanggal_tanggapan)->format('d-m-Y H:i') }}</span>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="text-gray-500">Belum ada tanggapan dari petugas.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
