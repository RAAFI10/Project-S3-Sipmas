<?php

namespace App\Exports;

use App\Models\Pengaduan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PengaduanExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Pengaduan::with(['user','kategori'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Pelapor',
            'Kategori',
            'Judul Laporan',
            'Isi Laporan',
            'Lokasi',
            'Status',
            'Dilihat Admin',
            'Tanggal Pengaduan'
        ];
    }

    public function map($pengaduan): array
    {
        return [
            $pengaduan->id_pengaduan,
            $pengaduan->user->nama ?? '',
            $pengaduan->kategori->nama_kategori ?? '',
            $pengaduan->judul_laporan,
            $pengaduan->isi_laporan,
            $pengaduan->lokasi,
            $pengaduan->status,
            $pengaduan->dilihat_admin,
            $pengaduan->tanggal_pengaduan,
        ];
    }
}
