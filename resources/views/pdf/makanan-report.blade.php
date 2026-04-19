<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1f2937; background: #fff; }

    .header { background: #1e293b; padding: 24px 32px; color: #ffffff; }
    .header-top { display: flex; justify-content: space-between; align-items: flex-start; }
    .brand { font-size: 18px; font-weight: 700; color: #ffffff; }
    .brand-sub { font-size: 9px; color: #94a3b8; margin-top: 2px; }
    .header-date { text-align: right; font-size: 9px; color: #94a3b8; }
    .report-title { margin-top: 14px; font-size: 14px; font-weight: 700; color: #ffffff; }
    .report-sub { font-size: 9px; color: #64748b; margin-top: 2px; }

    .summary-bar { background: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 32px; display: table; width: 100%; }
    .summary-item { display: table-cell; padding-right: 24px; vertical-align: middle; }
    .summary-item label { font-size: 8px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; display: block; }
    .summary-item value { font-size: 16px; font-weight: 700; color: #1e293b; display: block; }
    .summary-item .accent { color: #059669; }

    .section { padding: 16px 32px; }
    .section-title { font-size: 11px; font-weight: 700; color: #1e293b; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 2px solid #e2e8f0; }

    table { width: 100%; border-collapse: collapse; }
    thead tr { background: #1e293b; color: white; }
    thead th { padding: 8px 10px; font-size: 8px; font-weight: 600; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; }
    thead th.center { text-align: center; }
    tbody tr:nth-child(even) { background: #f8fafc; }
    tbody td { padding: 7px 10px; font-size: 10px; border-bottom: 1px solid #f1f5f9; }
    tbody td.center { text-align: center; }

    .badge { display: inline-block; padding: 2px 7px; border-radius: 20px; font-size: 8px; font-weight: 600; }
    .badge-pagi  { background: #fef3c7; color: #92400e; }
    .badge-siang { background: #dbeafe; color: #1e40af; }
    .badge-malam { background: #e0e7ff; color: #3730a3; }
    .badge-snack { background: #dcfce7; color: #166534; }

    .fav { color: #e11d48; font-weight: 700; }

    .footer { margin-top: 20px; padding: 12px 32px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; }
    .footer-text { font-size: 8px; color: #94a3b8; }
</style>
</head>
<body>

<div class="header">
    <div class="header-top">
        <div>
            <div class="brand">&#9829; InistiShape</div>
            <div class="brand-sub">IoT BMI Monitor System</div>
        </div>
        <div class="header-date">
            Dicetak: {{ $generatedAt }}<br>
            Laporan Data Makanan
        </div>
    </div>
    <div class="report-title">LAPORAN DATA MAKANAN</div>
    <div class="report-sub">Daftar lengkap menu makanan beserta informasi gizi dan total favorit pengguna</div>
</div>

<div class="summary-bar">
    <div class="summary-item">
        <label>Total Makanan</label>
        <value>{{ $makanan->count() }}</value>
    </div>
    <div class="summary-item">
        <label>Total Difavoritkan</label>
        <value><span class="accent">{{ $totalFavorit }}</span></value>
    </div>
    <div class="summary-item">
        <label>Sarapan Pagi</label>
        <value>{{ $makanan->where('waktu_makan', 'pagi')->count() }}</value>
    </div>
    <div class="summary-item">
        <label>Makan Siang</label>
        <value>{{ $makanan->where('waktu_makan', 'siang')->count() }}</value>
    </div>
    <div class="summary-item">
        <label>Makan Malam</label>
        <value>{{ $makanan->where('waktu_makan', 'malam')->count() }}</value>
    </div>
    <div class="summary-item">
        <label>Camilan</label>
        <value>{{ $makanan->where('waktu_makan', 'snack')->count() }}</value>
    </div>
</div>

<div class="section">
    <div class="section-title">Daftar Makanan</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Makanan</th>
                <th class="center">Sesi</th>
                <th class="center">Kalori (kal)</th>
                <th class="center">Protein (g)</th>
                <th class="center">Karbo (g)</th>
                <th class="center">Lemak (g)</th>
                <th class="center">Favorit</th>
                <th class="center">Ditambah Oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach($makanan as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="font-weight:600">{{ $item->nama_makanan }}</td>
                    <td class="center">
                        <span class="badge badge-{{ $item->waktu_makan }}">
                            {{ ['pagi'=>'Pagi','siang'=>'Siang','malam'=>'Malam','snack'=>'Snack'][$item->waktu_makan] ?? $item->waktu_makan }}
                        </span>
                    </td>
                    <td class="center" style="color:#ea580c;font-weight:600">{{ $item->kalori }}</td>
                    <td class="center">{{ $item->protein }}</td>
                    <td class="center">{{ $item->karbohidrat }}</td>
                    <td class="center">{{ $item->lemak }}</td>
                    <td class="center"><span class="fav">{{ $item->disukai_count }}</span></td>
                    <td class="center" style="color:#64748b">{{ $item->admin?->name ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="footer">
    <div class="footer-text">InistiShape &mdash; IoT BMI Monitor &copy; {{ now()->year }}</div>
    <div class="footer-text">{{ $generatedAt }}</div>
</div>

</body>
</html>
