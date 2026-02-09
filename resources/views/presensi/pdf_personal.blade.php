<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Presensi - {{ $user->name }}</title>
    <style>
        @page { margin: 0.8cm; }
        body { font-family: 'Helvetica', sans-serif; font-size: 9px; color: #334155; margin: 0; padding: 0; }
        
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 10px; margin-bottom: 15px; text-align: center; }
        .header h2 { margin: 0; color: #1e293b; text-transform: uppercase; font-size: 14px; }
        
        .info-table { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
        .info-table td { padding: 2px 0; font-size: 10px; border: none !important; }
        
        .summary-container { margin-bottom: 20px; width: 100%; clear: both; }
        .summary-box { 
            float: left; width: 23%; background: #f8fafc; border: 1px solid #e2e8f0; 
            border-radius: 6px; padding: 8px 0; text-align: center; margin-right: 8px;
        }
        .summary-value { display: block; font-size: 14px; font-weight: bold; color: #4f46e5; }

        .data-table { width: 100%; border-collapse: collapse; table-layout: fixed; border: 1px solid #e2e8f0; }
        .data-table th { 
            background-color: #4f46e5; color: white; font-size: 8px; padding: 8px 2px; 
            text-transform: uppercase; border: 1px solid #4338ca; text-align: center;
        }
        .data-table td { border: 1px solid #e2e8f0; text-align: center; vertical-align: middle; padding: 5px 0; overflow: hidden; }

        /* Pengaturan Lebar Kolom */
        .col-no { width: 25px; }
        .col-tgl { width: 95px; text-align: left !important; padding-left: 5px !important; }
        .col-jam { width: 45px; }
        .col-foto { width: 120px; text-align: center !important; } 
        .col-status { width: 55px; }

        .badge { padding: 2px 4px; border-radius: 3px; font-weight: bold; font-size: 7px; text-transform: uppercase; display: inline-block; }
        .hadir { background-color: #dcfce7; color: #16a34a; }
        .izin, .sakit { background-color: #fef3c7; color: #d97706; }
        .alpa { background-color: #fee2e2; color: #dc2626; }
        .off { background-color: #e0e7ff; color: #4338ca; } /* Style untuk Libur/OFF */

        .badge-manual { 
            font-size: 6px; color: #6366f1; border: 1px dashed #6366f1; 
            padding: 2px; border-radius: 4px; background-color: #f5f3ff;
            text-align: center; line-height: 1.1; width: 70px; margin: 0 auto;
        }

        .foto-container { display: block; text-align: center; width: 100%; margin: 0 auto; }
        .foto-box { display: inline-block; width: 40px; text-align: center; margin: 0 3px; vertical-align: top; }
        .img-presensi { width: 35px; height: 35px; border-radius: 3px; border: 1px solid #e2e8f0; object-fit: cover; }
        .img-lampiran { width: 80px; height: 40px; border-radius: 3px; border: 1px solid #cbd5e1; object-fit: cover; }
        .img-label { display: block; font-size: 5px; font-weight: bold; text-transform: uppercase; margin-top: 2px; color: #64748b; }
        
        .footer { margin-top: 30px; width: 100%; }
        .signature { float: right; width: 150px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Presensi Bulanan</h2>
        <p>Periode: {{ $nama_bulan }} {{ $tahun }}</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="10%"><strong>Nama</strong></td>
            <td width="40%">: {{ $user->name }}</td>
            <td width="10%"><strong>Jabatan</strong></td>
            <td width="40%">: {{ $user->peran ?? 'Karyawan' }}</td>
        </tr>
    </table>

    <div class="summary-container">
        <div class="summary-box"><span class="summary-value">{{ $totalHadir }}</span>Hadir</div>
        <div class="summary-box"><span class="summary-value">{{ $totalIzinSakit }}</span>Izin/Sakit</div>
        <div class="summary-box"><span class="summary-value">{{ $totalLibur }}</span>Libur (OFF)</div>
        <div class="summary-box" style="margin-right:0;"><span class="summary-value">{{ $totalAlpa }}</span>Alpa</div>
        <div style="clear: both;"></div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-tgl">Hari, Tanggal</th>
                <th class="col-jam">Masuk</th>
                <th class="col-foto">Bukti / Foto</th>
                <th class="col-jam">Pulang</th>
                <th class="col-status">Status</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan_angka, $tahun); 
                $hariIni = (int)date('d');
                $bulanSkrg = (int)date('m');
                $tahunSkrg = (int)date('Y');
            @endphp
            @for($i = 1; $i <= $jumlahHari; $i++)
                @php
                    $tgl_skrg = sprintf('%04d-%02d-%02d', $tahun, $bulan_angka, $i);
                    $p = $presensi->where('tanggal', $tgl_skrg)->first();
                    
                    // CEK JADWAL SHIFT (OFF/LIBUR)
                    $cekJadwal = $jadwal_shift->where('tanggal', $tgl_skrg)->first();
                    $isOff = ($cekJadwal && strtoupper($cekJadwal->status) == 'OFF');

                    $imgIn = $imgOut = $imgLampiran = null;
                    $isManual = false;
                    $jamMasuk = $p ? $p->jam_masuk : '--:--';
                    $jamPulang = $p ? $p->jam_pulang : '--:--';
                    
                    // Tentukan Status Awal
                    if ($p) {
                        $statusAbsen = strtoupper($p->status);
                    } elseif ($isOff) {
                        $statusAbsen = 'OFF';
                        $jamMasuk = 'LIBUR';
                        $jamPulang = 'LIBUR';
                    } else {
                        $statusAbsen = 'ALPA';
                    }

                    // Cek Pengajuan Manual (Lupa Absen dll)
                    $cekPengajuan = DB::table('pengajuan_absens') 
                        ->where('user_id', $user->id)
                        ->where('tanggal', $tgl_skrg)
                        ->where('status', 'disetujui')
                        ->first();
                    
                    if($cekPengajuan) {
                        $isManual = true;
                        $statusAbsen = 'HADIR';
                        $jamMasuk = $cekPengajuan->jam_masuk ?? '--:--';
                        $jamPulang = $cekPengajuan->jam_pulang ?? '--:--';
                    }

                    // Sembunyikan ALPA untuk tanggal yang belum terlewati
                    if ($statusAbsen == 'ALPA') {
                        if ($tahun > $tahunSkrg || ($tahun == $tahunSkrg && $bulan_angka > $bulanSkrg) || ($tahun == $tahunSkrg && $bulan_angka == $bulanSkrg && $i > $hariIni)) {
                            $statusAbsen = '-';
                        }
                    }

                    // Ambil Foto jika Hadir
                    if ($p && !$isManual) {
                        if ($p->foto_masuk && file_exists(public_path('uploads/absensi/'.$p->foto_masuk))) {
                            $imgIn = 'data:image/jpeg;base64,' . base64_encode(file_get_contents(public_path('uploads/absensi/'.$p->foto_masuk)));
                        }
                        if ($p->foto_pulang && file_exists(public_path('uploads/absensi/'.$p->foto_pulang))) {
                            $imgOut = 'data:image/jpeg;base64,' . base64_encode(file_get_contents(public_path('uploads/absensi/'.$p->foto_pulang)));
                        }
                    }

                    // Ambil Lampiran jika Izin/Sakit
                    if (in_array(strtolower($statusAbsen), ['izin', 'sakit'])) {
                        $dataIzin = DB::table('izins')->where('user_id', $user->id)
                            ->whereRaw('? BETWEEN tanggal_mulai AND tanggal_selesai', [$tgl_skrg])->first();
                        if ($dataIzin && $dataIzin->lampiran && file_exists(public_path('uploads/izin/'.$dataIzin->lampiran))) {
                            $imgLampiran = 'data:image/jpeg;base64,' . base64_encode(file_get_contents(public_path('uploads/izin/'.$dataIzin->lampiran)));
                        }
                    }
                @endphp
                <tr>
                    <td>{{ $i }}</td>
                    <td class="col-tgl">{{ \Carbon\Carbon::parse($tgl_skrg)->translatedFormat('l, d M Y') }}</td>
                    <td style="color: {{ $isOff ? '#64748b' : '#4f46e5' }}; font-weight:bold;">{{ $jamMasuk }}</td>
                    <td class="col-foto">
                        <div class="foto-container">
                            @if(in_array(strtolower($statusAbsen), ['izin', 'sakit']))
                                @if($imgLampiran)
                                    <img src="{{ $imgLampiran }}" class="img-lampiran">
                                    <span class="img-label">Lampiran {{ $statusAbsen }}</span>
                                @else
                                    <span style="color: #94a3b8; font-size: 7px;">Tanpa Lampiran</span>
                                @endif
                            @elseif($isOff)
                                <span style="color: #94a3b8; font-size: 8px;">Jadwal Libur</span>
                            @elseif($isManual)
                                <div class="badge-manual"><strong>APPROVED</strong><br>BY ADMIN</div>
                            @elseif($statusAbsen == 'HADIR')
                                @if($imgIn)
                                    <div class="foto-box">
                                        <img src="{{ $imgIn }}" class="img-presensi">
                                        <span class="img-label">IN</span>
                                    </div>
                                @endif
                                @if($imgOut)
                                    <div class="foto-box">
                                        <img src="{{ $imgOut }}" class="img-presensi">
                                        <span class="img-label">OUT</span>
                                    </div>
                                @endif
                                @if(!$imgIn && !$imgOut) - @endif
                            @else
                                -
                            @endif
                        </div>
                    </td>
                    <td style="color: {{ $isOff ? '#64748b' : '#f43f5e' }}; font-weight:bold;">{{ $jamPulang }}</td>
                    <td><span class="badge {{ strtolower($statusAbsen) }}">{{ $statusAbsen }}</span></td>
                </tr>
            @endfor
        </tbody>
    </table>

    <div class="footer">
        <div class="signature">
            <p>Admin Personalia,</p>
            <div style="height: 40px;"></div>
            <p><strong>{{ Auth::user()->name }}</strong></p>
        </div>
    </div>
</body>
</html>