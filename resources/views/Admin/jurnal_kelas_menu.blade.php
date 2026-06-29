@extends('Admin.layout.template')

@section('content')
<style>
    .jurnal-container { 
        max-width: 1000px; 
        margin: 20px auto; 
        background: #fff; 
        padding: 25px; 
        border-radius: 8px; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
    }
    .header-flex { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        border-bottom: 2px solid #eee; 
        padding-bottom: 15px; 
        margin-bottom: 20px; 
    }
    .header-flex h2 { margin: 0; color: #2c3e50; font-size: 20px; }
    .btn-jurnal { 
        padding: 8px 16px; 
        border-radius: 4px; 
        text-decoration: none; 
        font-weight: bold; 
        font-size: 13px; 
        display: inline-block; 
        cursor: pointer; 
    }
    .btn-back { background-color: #6c757d; color: #fff; }
    .btn-print { background-color: #28a745; color: #fff; }
    .btn-print:hover { background-color: #218838; color: #fff; }
    .table-jurnal { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .table-jurnal th, .table-jurnal td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
    .table-jurnal th { background-color: #f1f3f5; color: #495057; font-weight: 600; text-transform: uppercase; font-size: 11px; }
    .table-jurnal tr:hover { background-color: #f8f9fa; }
    .badge-sks { background: #e9ecef; color: #495057; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
    .text-center { text-align: center !important; }
</style>

<div class="jurnal-container">
    <div class="header-flex">
        <div>
            <h2>Daftar Mata Kuliah Kelas {{ $kelas }}</h2>
            <small style="color: #777;">Tahun Akademik: {{ $tahun_akademik }}</small>
        </div>
        <a href="{{ route('Admin.cetakJurnalFilter') }}" class="btn-jurnal btn-back">← Kembali Pilih Kelas</a>
    </div>

    <table class="table-jurnal">
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 35%;">Mata Kuliah</th>
                <th style="width: 35%;">Dosen Pengampu</th>
                <th style="width: 10%; text-align: center;">SKS</th>
                <th style="width: 15%; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftar_matakuliah as $index => $mk)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td style="font-weight: bold; color: #0056b3;">{{ $mk->matakuliah }}</td>
                    <td>{{ $mk->nama_dosen_pengampu ?? $mk->dosen ?? '-' }}</td>
                    <td style="text-align: center;"><span class="badge-sks">{{ $mk->sks ?? '2' }} SKS</span></td>
                    <td style="text-align: center;">
                        <a href="{{ route('Admin.cetakJurnal', ['kelas' => $kelas, 'matakuliah' => $mk->matakuliah, 'tahun_akademik' => $tahun_akademik]) }}" class="btn-jurnal btn-print">
                            Lihat & Cetak
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #888; padding: 30px;">Tidak ada mata kuliah aktif di kelas ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection