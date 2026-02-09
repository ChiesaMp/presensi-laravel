<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Absensi - {{ $nama_bulan }}</title>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Helvetica', sans-serif; color: #334155; margin: 0; padding: 0; line-height: 1.4; }
        
        /* Header Section */
        .header { border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 25px; }
        .header h2 { margin: 0; color: #1e293b; text-transform: uppercase; letter-spacing: 1px; font-size: 18px; }
        .header p { margin: 5px 0 0 0; font-size: 12px; color: #64748b; font-weight: bold; }
        
        /* Stats Table */
        .stats-table { width: 100%; margin-bottom: 25px; border-spacing: 10px 0; margin-left: -10px; }
        .card { 
            background: #f8fafc; 
            border-radius: 8px; 
            border: 1px solid #e2e8f0;
            text-align: center;
            padding: 10px;
        }
        .card-label { display: block; font-size: 8px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 2px; }
        .card-value { display: block; font-size: 15px; font-weight: 800; color: #4f46e5; }

        /* Main Data Table */
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; table-layout: fixed; }
        .data-table th { background-color: #4f46e5; color: white; font-size: 9px; padding: 10px 5px; text-transform: uppercase; text-align: center; border: 1px solid #4338ca; }
        .data-table td { padding: 8px 5px; border: 1px solid #f1f5f9; font-size: 9px; text-align: center; vertical-align: middle; word-wrap: break-word; }
        
        /* Attendance Photos - UKURAN TETAP */
        .container-foto { display: block; width: 100%; text-align: center; }
        .box-foto { display: inline-block; width: 40px; text-align: center; margin: 0 2px; vertical-align: top; }
        .img-presensi { width: 38px; height: 38px; border-radius: 4px; border: 1px solid #e2e8f0; object-fit: cover; }
        .photo-label { font-size: 6px; color: #94a3b8; display: block; margin-top: 2px; font-weight: bold; }

        /* Status Badges */
        .badge { padding: 3px 6px; border-radius: 4px; font-weight: bold; font-size: 8px; text-transform: uppercase; display: inline-block; }
        .status-hadir { background-color: #dcfce7; color: #16a34a; }
        .status-izin { background-color: #fef3c7; color: #d97706; }
        .status-sakit { background-color: #fee2e2; color: #dc2626; }
        .status-libur { background-color: #fee2e2; color: #991b1b; } 
        .status-off { background-color: #eff6ff; color: #1e40af; } 
        
        /* Footer & Signature */
        .footer-container { margin-top: 30px; width: 100%; }
        .footer-info { font-size: 8px; color: #94a3b8; vertical-align: bottom; }
        .signature-box { width: 180px; text-align: center; font-size: 10px; }
        .signature-space { margin-top: 40px; border-bottom: 1px solid #334155; width: 100%; margin-bottom: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Presensi Karyawan</h2>
        <p>Periode: {{ $nama_bulan }} {{ $tahun }}</p>
    </div>

    <table class="stats-table">
        <tr>
            <td class="card">
                <span class="card-label">Total Hadir</span>
                <span class="card-value">{{ $data->where('status', 'Hadir')->count() }}</span>
            </td>
            <td class="card">
                <span class="card-label">Izin / Sakit</span>
                <span class="card-value">{{ $data->whereIn('status', ['Izin', 'Sakit'])->count() }}</span>
            </td>
            <td class="card">
                <span class="card-label">Total Record</span>
                <span class="card-value">{{ $data->count() }}</span>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="25">No</th>
                <th width="80">Karyawan</th>
                <th width="65">Tanggal</th>
                <th width="45">Masuk</th>
                <th width="45">Pulang</th>
                <th width="100">Bukti Foto</th>
                <th width="50">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $p)
            @php
                $tgl = $p->tanggal ?? $p->tgl_presensi;
                $hari = date('D', strtotime($tgl));
                $libur = DB::table('hari_libur')->where('tanggal', $tgl)->first();
                $nama_user = $p->name ?? ($p->user->name ?? 'User Tak Dikenal');
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td style="text-align: left; font-weight: bold; padding-left: 5px;">{{ $nama_user }}</td>
                <td>{{ date('d/m/Y', strtotime($tgl)) }}</td>
                <td style="color: #4f46e5; font-weight: bold;">{{ $p->jam_masuk ?? '--:--' }}</td>
                <td style="color: #f43f5e;">{{ $p->jam_pulang ?? '--:--' }}</td>
                <td>
                    @if(!empty($p->foto_masuk) || !empty($p->foto_pulang))
                        <div class="container-foto">
                            @if(!empty($p->foto_masuk))
                                <div class="box-foto">
                                    <img src="{{ public_path('uploads/absensi/' . $p->foto_masuk) }}" class="img-presensi">
                                    <span class="photo-label">IN</span>
                                </div>
                            @endif
                            @if(!empty($p->foto_pulang))
                                <div class="box-foto">
                                    <img src="{{ public_path('uploads/absensi/' . $p->foto_pulang) }}" class="img-presensi">
                                    <span class="photo-label">OUT</span>
                                </div>
                            @endif
                        </div>
                    @else
                        <span style="color: #94a3b8; font-size: 7px; font-style: italic;">NO PHOTO</span>
                    @endif
                </td>
                <td>
                    @if($libur)
                        <span class="badge status-libur">LIBUR</span>
                    @elseif($hari == 'Sun')
                        <span class="badge status-off">OFF</span>
                    @else
                        <span class="badge status-{{ strtolower($p->status) }}">
                            {{ $p->status }}
                        </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding: 20px; color: #94a3b8;">Tidak ada data pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer-container">
        <tr>
            <td class="footer-info" style="text-align: left;">
                Dicetak pada {{ date('d F Y, H:i') }} WIB<br>
                Sistem Absensi Digital
            </td>
            <td width="200">
                <div class="signature-box" style="float: right;">
                    <p>Admin Personalia,</p>
                    <div class="signature-space"></div>
                    <p><strong>{{ Auth::user()->name }}</strong></p>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>