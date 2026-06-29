<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Jurnal Perkuliahan dan Absensi - {{ $kelas }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #000;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }

        .header-section {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .header-section td {
            vertical-align: top;
            border: none;
        }

        .title-doc {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .meta-table td {
            padding: 3px 5px;
            font-size: 11px;
            border: none;
        }

        .meta-label {
            width: 120px;
        }

        .meta-titik {
            width: 10px;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
        }

        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 4px 5px;
            text-align: left;
            vertical-align: middle;
        }

        .main-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            font-size: 10px;
            text-transform: uppercase;
        }

        .text-center {
            text-align: center !important;
        }

        .ttd-section {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .ttd-section td {
            border: none;
            width: 33%;
            vertical-align: top;
            font-size: 11px;
        }

        .btn-print-area {
            margin: 15px;
            text-align: right;
        }

        .btn-download {
            background-color: #dc3545;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
        }

        @media print {
    /* Sembunyikan tombol unduh, navbar sidebar admin, dan footer bawaan web agar tidak masuk ke PDF */
    .btn-print-area, 
    nav, 
    .sidebar, 
    footer,
    .main-header { 
        display: none !important; 
    }
    
    /* Atur layout kertas agar presisi saat di-save ke PDF */
    body { 
        background-color: #fff; 
        padding: 0; 
        margin: 0;
    }
    .container, .card {
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }

        }
    </style>
</head>

<body>

    <div class="btn-print-area">
    <a href="#" onclick="window.print(); return false;" class="btn-download" style="background-color: #28a745; color: white; padding: 10px 20px; text-decoration: none; font-weight: bold; border-radius: 4px; display: inline-block;">
        Cetak / Simpan Sebagai PDF
    </a>
</div>

    <div class="title-doc">
        JURUSAN KOMPUTER DAN BISNIS - PROGRAM STUDI {{ strtoupper($jadwal->prodi ?? 'TEKNIK INFORMATIKA') }}<br>
        <span style="font-size: 12px; font-weight: normal;">JURNAL PERKULIAHAN DAN PRESENSI MAHASISWA</span>
    </div>

    <table class="meta-table">
        <tr>
            <td class="meta-label">Mata Kuliah</td>
            <td class="meta-titik">:</td>
            <td style="font-weight: bold;">{{ $jadwal->matakuliah ?? '-' }}</td>
            <td class="meta-label">SKS</td>
            <td class="meta-titik">:</td>
            <td>{{ $jadwal->sks ?? '2' }}</td>
            <td class="meta-label">Semester</td>
            <td class="meta-titik">:</td>
            <td>{{ $jadwal->semester ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Dosen Pengampu</td>
            <td class="meta-titik">:</td>
            <td>{{ $jadwal->nama_dosen ?? '-' }}</td>
            <td class="meta-label">Jam Kuliah</td>
            <td class="meta-titik">:</td>
            <td>{{ $jadwal->jam_mulai ?? '-' }} s/d {{ $jadwal->jam_selesai ?? '-' }}</td>
            <td class="meta-label">Kelas</td>
            <td class="meta-titik">:</td>
            <td style="font-weight: bold;">{{ $kelas }}</td>
        </tr>
        <tr>
            <td class="meta-label">Tahun Akademik</td>
            <td class="meta-titik">:</td>
            <td>{{ $tahun_akademik }}</td>
            <td colspan="6"></td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th rowspan="2" style="width: 3%;">NO</th>
                <th rowspan="2" style="width: 10%;">NPM / NIM</th>
                <th rowspan="2" style="width: 25%;">NAMA MAHASISWA</th>
                <th colspan="9">PERTEMUAN KE-</th>
                <th colspan="4">REKAP</th>
            </tr>
            <tr>
                @for($i = 1; $i <= 9; $i++)
                    <th style="width: 4%;">{{ $i }}</th>
                    @endfor
                    <th style="width: 2.5%;">H</th>
                    <th style="width: 2.5%;">S</th>
                    <th style="width: 2.5%;">I</th>
                    <th style="width: 2.5%;">A</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarMahasiswa as $index => $mhs)
            @php
            $hadir = 0; $sakit = 0; $izin = 0; $alfa = 0;
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama_mahasiswa }}</td>

                @for($p = 1; $p <= 9; $p++)
                    @php
                    $status=$kehadiran[$mhs->nim][$p] ?? '-';
                    $statusLower = strtolower($status);

                    if($statusLower == 'hadir' || $statusLower == 'h') $hadir++;
                    elseif($statusLower == 'sakit' || $statusLower == 's') $sakit++;
                    elseif($statusLower == 'izin' || $statusLower == 'i') $izin++;
                    elseif($statusLower == 'alpa' || $statusLower == 'alfa' || $statusLower == 'a') $alfa++;
                    @endphp
                    <td class="text-center" style="font-weight: bold; font-size: 10px;">
                        @if($statusLower == 'hadir' || $statusLower == 'h') ✓
                        @elseif($statusLower == 'sakit' || $statusLower == 's') S
                        @elseif($statusLower == 'izin' || $statusLower == 'i') I
                        @elseif($statusLower == 'alpa' || $statusLower == 'alfa' || $statusLower == 'a') A
                        @else - @endif
                    </td>
                    @endfor

                    <td class="text-center" style="background-color: #fafafa;">{{ $hadir ?: '-' }}</td>
                    <td class="text-center" style="background-color: #fafafa; color: #0056b3;">{{ $sakit ?: '-' }}</td>
                    <td class="text-center" style="background-color: #fafafa; color: #ffc107;">{{ $izin ?: '-' }}</td>
                    <td class="text-center" style="background-color: #fafafa; color: #dc3545;">{{ $alfa ?: '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="16" class="text-center">Tidak ada data mahasiswa terdaftar pada kelas ini.</td>
            </tr>
            @endforelse

            <tr style="background-color: #f9f9f9; font-weight: bold;">
                <td colspan="3" class="text-center">TANDA TANGAN DOSEN PENGAMPU</td>
                @for($p = 1; $p <= 9; $p++)
                    <td style="height: 35px;" class="text-center"><small style="font-size: 8px; color: #777;">Paraf</small></td>
                    @endfor
                    <td colspan="4" style="background-color: #f2f2f2;"></td>
            </tr>
        </tbody>
    </table>

    <table class="ttd-section">
        <tr>
            <td>
                <b>KETERANGAN STATUS:</b><br>
                ✓ = Hadir (H)<br>
                S = Sakit<br>
                I = Izin<br>
                A = Alfa / Tanpa Keterangan
            </td>
            <td></td>
            <td>
                Cilacap, {{ \Carbon\Carbon::now()->isoFormat('D MMMM YYYY') }}<br>
                Jurusan Komputer dan Bisnis<br>
                Ketua,<br>
                <br>
                <br>
                <br>
                <br>
                <strong style="text-decoration: underline;">{{ $ketuaJurusan['nama'] }}</strong><br>
                NIP. {{ $ketuaJurusan['nip'] }}
            </td>
        </tr>
    </table>

</body>

</html>