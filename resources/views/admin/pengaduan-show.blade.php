@extends('layout.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-6 flex items-center">
            <svg class="w-8 h-8 mr-3 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            Detail Pengaduan
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Complaint Details -->
            <div class="space-y-6">
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Informasi Pengaduan</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Judul</label>
                            <p class="text-gray-900 font-medium">{{ $pengaduan->judul_laporan }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Kategori</label>
                            <p class="text-gray-900">{{ $pengaduan->kategori->nama_kategori ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Pemohon</label>
                            <p class="text-gray-900">{{ $pengaduan->user->nama ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Lokasi</label>
                            <p class="text-gray-900">{{ $pengaduan->lokasi }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Status</label>
                            <form method="POST" action="{{ route('admin.pengaduan.updateStatus', $pengaduan->id_pengaduan) }}" class="inline-block">
                                @csrf
                                <select name="status" onchange="this.form.submit()"
                                        class="px-3 py-1 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                    <option value="baru" {{ $pengaduan->status === 'baru' ? 'selected' : '' }}>Baru</option>
                                    <option value="diproses" {{ $pengaduan->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="selesai" {{ $pengaduan->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </form>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">Dilihat Admin</label>
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-1 rounded-full text-xs font-medium
                                    @if($pengaduan->dilihat_admin === 'ya') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ $pengaduan->dilihat_admin === 'ya' ? 'Sudah Dilihat' : 'Belum Dilihat' }}
                                </span>
                                @if($pengaduan->dilihat_admin === 'tidak')
                                <span class="text-xs text-gray-500">(Akan otomatis ditandai sudah dilihat saat melihat detail)</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Isi Laporan</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $pengaduan->isi_laporan }}</p>
                </div>
            </div>

            <!-- Photo and Responses -->
            <div class="space-y-6">
                @if($pengaduan->foto)
                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Foto Bukti</h3>
                    <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Foto pengaduan"
                         class="w-full max-w-md mx-auto rounded-lg shadow-md">
                </div>
                @endif

                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Tanggapan</h3>
                    @forelse($pengaduan->tanggapan as $t)
                    <div class="bg-white border border-gray-200 rounded-lg p-4 mb-4 shadow-sm">
                        <p class="text-gray-700 mb-2">{{ $t->isi_tanggapan }}</p>
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                            <span>{{ $t->user->nama ?? 'Petugas' }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ \Carbon\Carbon::parse($t->tanggal_tanggapan)->format('d-m-Y H:i') }}</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 italic">Belum ada tanggapan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
