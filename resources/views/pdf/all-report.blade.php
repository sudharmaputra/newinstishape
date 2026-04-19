<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1f2937; background: #fff; }

    /* Header */
    .header { background: #1e293b; padding: 22px 32px; color: #ffffff; }
    .header-top { display: flex; justify-content: space-between; align-items: flex-start; }
    .brand { font-size: 18px; font-weight: 700; color: #ffffff; }
    .brand-sub { font-size: 9px; color: #94a3b8; margin-top: 2px; }
    .header-date { text-align: right; font-size: 9px; color: #94a3b8; }
    .report-title { margin-top: 14px; font-size: 14px; font-weight: 600; color: #ffffff; }
    .report-sub { font-size: 9px; color: #64748b; margin-top: 2px; }

    /* Section */
    .section { padding: 18px 32px; }
    .section-title { font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 2px solid #e2e8f0; }

    /* Table */
    table { width: 100%; border-collapse: collapse; }
    thead tr { background: #1e293b; color: white; }
    thead th { padding: 8px 10px; font-size: 8px; font-weight: 600; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; }
    thead th.center { text-align: center; }
    tbody tr:nth-child(even) { background: #f8fafc; }
    tbody td { padding: 7px 10px; font-size: 10px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
    tbody td.center { text-align: center; }

    .badge { display: inline-block; padding: 2px 7px; border-radius: 20px; font-size: 8px; font-weight: 600; }
    .badge-normal  { background: #dcfce7; color: #166534; }
    .badge-kurus   { background: #dbeafe; color: #1e40af; }
    .badge-gemuk   { background: #fef3c7; color: #92400e; }
    .badge-obesitas{ background: #fee2e2; color: #991b1b; }
    .badge-unknown { background: #f1f5f9; color: #64748b; }

    .avatar { display: inline-block; width: 22px; height: 22px; border-radius: 11px; background: #d1fae5; color: #065f46; font-weight: 700; font-size: 10px; text-align: center; padding-top: 5px; margin-right: 7px; vertical-align: middle; }
    .name-cell { vertical-align: middle; }

    .footer { margin-top: 20px; padding: 12px 32px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; }
    .footer-text { font-size: 8px; color: #94a3b8; }

    .no-data { text-align: center; padding: 30px; color: #94a3b8; }
</style>
</head>
<body>

{{-- Header --}}
<div class="header">
    <div class="header-top">
        <div>
            <div class="brand">&#9829; InistiShape</div>
            <div class="brand-sub">IoT BMI Monitor System</div>
        </div>
        <div class="header-date">
            Dicetak: {{ $generatedAt }}<br>
            Laporan Semua Pengguna
        </div>
    </div>
    <div class="report-title">Laporan Kesehatan Seluruh Pengguna</div>
    <div class="report-sub">Ringkasan data terkini dari semua pengguna terdaftar</div>
</div>


<div class="section">
    <div class="section-title">Data Pengukuran Terkini Semua Pengguna</div>

    @if($users->isEmpty())
        <div class="no-data">Belum ada pengguna terdaftar.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Pengguna</th>
                    <th>Email</th>
                    <th class="center">Umur</th>
                    <th class="center">Kelamin</th>
                    <th class="center">Berat (kg)</th>
                    <th class="center">Tinggi (cm)</th>
                    <th class="center">BMI</th>
                    <th class="center">Status BMI</th>
                    <th class="center">Tensi (mmHg)</th>
                    <th class="center">Suka Makanan</th>
                    <th class="center">Ukur Terakhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $i => $p)
                    @php
                        $cls = match($p->bmi_label) {
                            'Normal'  => 'badge-normal',
                            'Kurus'   => 'badge-kurus',
                            'Gemuk'   => 'badge-gemuk',
                            'Obesitas'=> 'badge-obesitas',
                            default   => 'badge-unknown',
                        };
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td style="font-weight:600">{{ $p->name }}</td>
                        <td style="color:#64748b">{{ $p->email }}</td>
                        <td class="center">{{ $p->usia ? $p->usia . ' thn' : '—' }}</td>
                        <td class="center">{{ $p->jenis_kel === 'L' ? 'L' : ($p->jenis_kel === 'P' ? 'P' : '—') }}</td>
                        <td class="center">{{ $p->berat ?? '—' }}</td>
                        <td class="center">{{ $p->tinggi ?? '—' }}</td>
                        <td class="center" style="font-weight:700">{{ $p->bmi ? number_format($p->bmi, 1) : '—' }}</td>
                        <td class="center"><span class="badge {{ $cls }}">{{ $p->bmi_label }}</span></td>
                        <td class="center">{{ $p->tensi_kon && $p->tensi_rel ? $p->tensi_kon . '/' . $p->tensi_rel : '—' }}</td>
                        <td class="center">{{ $p->jumlah_suka }}</td>
                        <td class="center">{{ $p->tgl_ukur ? \Carbon\Carbon::parse($p->tgl_ukur)->format('d M Y') : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="footer">
    <div class="footer-text">InistiShape &mdash; IoT BMI Monitor &copy; {{ now()->year }}</div>
    <div class="footer-text">Dokumen ini digenerate otomatis oleh sistem &mdash; {{ $generatedAt }}</div>
</div>

</body>
</html>
