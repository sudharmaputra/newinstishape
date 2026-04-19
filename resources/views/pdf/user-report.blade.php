<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1f2937; background: #fff; }

    /* Header */
    .header { background: #1e293b; padding: 28px 36px; color: #ffffff; }
    .header-top { display: flex; justify-content: space-between; align-items: flex-start; }
    .brand { font-size: 20px; font-weight: 700; letter-spacing: -0.3px; color: #ffffff; }
    .brand-sub { font-size: 10px; color: #94a3b8; margin-top: 2px; }
    .header-date { text-align: right; font-size: 10px; color: #94a3b8; }
    .report-title { margin-top: 18px; font-size: 15px; font-weight: 600; color: #ffffff; }
    .report-sub { font-size: 10px; color: #64748b; margin-top: 3px; }

    /* Profile card */
    .section { padding: 20px 36px; }
    .profile-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px 20px; margin-bottom: 20px; }
    .profile-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }
    .profile-item label { font-size: 9px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 3px; }
    .profile-item value { font-size: 12px; font-weight: 600; color: #1e293b; }

    /* Summary cards */
    .summary-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-bottom: 20px; }
    .summary-card { border-radius: 8px; padding: 12px 14px; text-align: center; }
    .summary-card .val { font-size: 18px; font-weight: 700; margin-bottom: 2px; }
    .summary-card .lbl { font-size: 9px; color: #64748b; }
    .card-bmi   { background: #ecfdf5; color: #059669; }
    .card-berat { background: #eff6ff; color: #3b82f6; }
    .card-tinggi{ background: #f0fdfa; color: #0d9488; }
    .card-tensi { background: #fff1f2; color: #e11d48; }
    .card-log   { background: #faf5ff; color: #7c3aed; }

    /* Section title */
    .section-title { font-size: 12px; font-weight: 700; color: #1e293b; margin-bottom: 10px; padding-bottom: 6px; border-bottom: 2px solid #e2e8f0; }

    /* Table */
    table { width: 100%; border-collapse: collapse; }
    thead tr { background: #1e293b; color: white; }
    thead th { padding: 9px 10px; font-size: 9px; font-weight: 600; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; }
    thead th.center { text-align: center; }
    tbody tr:nth-child(even) { background: #f8fafc; }
    tbody tr:hover { background: #f1f5f9; }
    tbody td { padding: 8px 10px; font-size: 10px; border-bottom: 1px solid #f1f5f9; }
    tbody td.center { text-align: center; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 9px; font-weight: 600; }
    .badge-normal  { background: #dcfce7; color: #166534; }
    .badge-kurus   { background: #dbeafe; color: #1e40af; }
    .badge-gemuk   { background: #fef3c7; color: #92400e; }
    .badge-obesitas{ background: #fee2e2; color: #991b1b; }
    .badge-unknown { background: #f1f5f9; color: #64748b; }

    /* Footer */
    .footer { margin-top: 24px; padding: 14px 36px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
    .footer-text { font-size: 9px; color: #94a3b8; }

    /* No data */
    .no-data { text-align: center; padding: 30px; color: #94a3b8; font-size: 11px; }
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
            Dicetak: {{ now()->format('d M Y, H:i') }} WITA<br>
            Laporan Pengukuran Individual
        </div>
    </div>
    <div class="report-title">LAPORAN DATA KESEHATAN PENGGUNA</div>
    <div class="report-sub">Sistem Monitoring BMI Berbasis IoT &mdash; InistiShape</div>
</div>


<div class="section">

    {{-- Profile --}}
    <div class="profile-card">
        <div class="profile-grid">
            <div class="profile-item">
                <label>Nama Lengkap</label>
                <value>{{ $user->name }}</value>
            </div>
            <div class="profile-item">
                <label>Email</label>
                <value>{{ $user->email }}</value>
            </div>
            <div class="profile-item">
                <label>No. Telepon</label>
                <value>{{ $user->no_telp ?? '—' }}</value>
            </div>
            <div class="profile-item" style="margin-top:10px">
                <label>Jenis Kelamin</label>
                <value>{{ $user->jenis_kel === 'L' ? 'Laki-laki' : ($user->jenis_kel === 'P' ? 'Perempuan' : '—') }}</value>
            </div>
            <div class="profile-item" style="margin-top:10px">
                <label>Tanggal Lahir</label>
                <value>{{ $user->tgl_lahir ? $user->tgl_lahir->format('d M Y') . ' (' . $user->usia . ' thn)' : '—' }}</value>
            </div>
            <div class="profile-item" style="margin-top:10px">
                <label>Jabatan</label>
                <value>{{ $user->jabatan ?? '—' }}</value>
            </div>
        </div>
    </div>

    {{-- Log Table --}}
    <div class="section-title">Riwayat Pengukuran</div>

    @if($logs->isEmpty())
        <div class="no-data">Belum ada data pengukuran.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th class="center">Berat (kg)</th>
                    <th class="center">Tinggi (cm)</th>
                    <th class="center">BMI</th>
                    <th class="center">Status BMI</th>
                    <th class="center">Tensi (mmHg)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $i => $log)
                    @php
                        $b = $log->bmi;
                        if (!$b)          { $lbl = '-';       $cls = 'badge-unknown'; }
                        elseif ($b < 18.5){ $lbl = 'Kurus';   $cls = 'badge-kurus'; }
                        elseif ($b < 25)  { $lbl = 'Normal';  $cls = 'badge-normal'; }
                        elseif ($b < 30)  { $lbl = 'Gemuk';   $cls = 'badge-gemuk'; }
                        else              { $lbl = 'Obesitas'; $cls = 'badge-obesitas'; }
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $log->tgl_ukur->format('d M Y') }}</td>
                        <td>{{ $log->created_at->format('H:i') }}</td>
                        <td class="center">{{ $log->berat }}</td>
                        <td class="center">{{ $log->tinggi }}</td>
                        <td class="center" style="font-weight:600">{{ number_format($log->bmi, 1) }}</td>
                        <td class="center"><span class="badge {{ $cls }}">{{ $lbl }}</span></td>
                        <td class="center">{{ $log->tensi_kon }}/{{ $log->tensi_rel }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="footer">
    <div class="footer-text">InistiShape &mdash; IoT BMI Monitor &copy; {{ now()->year }}</div>
    <div class="footer-text">Dokumen ini digenerate otomatis oleh sistem</div>
</div>

</body>
</html>
