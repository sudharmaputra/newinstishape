@extends('layouts.app')
@section('title', 'Rekomendasi Makanan')

@section('content')

@php
    $kategori = $ukurTerkini?->kategori?->kategori_bmi ?? null;
    $bmi      = $ukurTerkini?->bmi ?? 0;
@endphp

{{-- Header: Pilih Aktivitas --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h3 class="font-semibold text-gray-800 mb-1">Pilih Aktivitas Fisik</h3>
            <p class="text-xs text-gray-400">Rekomendasi makanan akan muncul sesuai kebutuhan kalori aktivitas yang dipilih</p>
        </div>
        <a href="{{ route('makanan.index') }}"
           class="flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
            </svg>
            Lihat Semua Menu
        </a>
    </div>

    <div class="flex flex-col sm:flex-row items-start sm:items-end gap-4">
        {{-- Toggle Per 100g / Per Serving --}}
        <div class="flex items-center gap-1 p-1 bg-gray-100 rounded-xl shrink-0">
            <button id="btn100g" onclick="setSajian('per_100g')"
                class="px-4 py-2 rounded-lg text-xs font-semibold transition-all bg-white text-emerald-700 shadow-sm">
                Per 100g
            </button>
            <button id="btnServing" onclick="setSajian('per_serving')"
                class="px-4 py-2 rounded-lg text-xs font-semibold transition-all text-gray-500 hover:text-gray-700">
                Per Serving
            </button>
        </div>

        <div class="w-full sm:w-72">
            <select id="selectAktivitas"
                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 text-sm font-medium focus:outline-none focus:border-emerald-500 bg-white transition-colors cursor-pointer">
                <option value="">— Pilih aktivitas fisik —</option>
                <option value="sangat_ringan">😴 Sangat Ringan &nbsp;(PA = 1.0)</option>
                <option value="ringan">🚶 Ringan &nbsp;(PA = {{ $gender === 'L' ? '1.11' : '1.12' }})</option>
                <option value="aktif">🏃 Aktif &nbsp;(PA = {{ $gender === 'L' ? '1.25' : '1.27' }})</option>
                <option value="sangat_aktif">🏋️ Sangat Aktif &nbsp;(PA = {{ $gender === 'L' ? '1.48' : '1.45' }})</option>
            </select>
        </div>

        {{-- TEE Summary — hanya muncul setelah pilih --}}
        <div id="teeSummary" class="hidden flex-1 grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="text-center bg-purple-50 rounded-xl py-3 px-2">
                <p class="text-xs text-gray-400 mb-0.5">TEE Dasar</p>
                <p class="font-bold text-purple-600" id="infTee">–</p>
                <p class="text-xs text-gray-400">kal</p>
            </div>
            <div class="text-center bg-emerald-50 rounded-xl py-3 px-2">
                <p class="text-xs text-gray-400 mb-0.5">Total Harian</p>
                <p class="font-bold text-emerald-600" id="infTotal">–</p>
                <p class="text-xs text-gray-400">kal</p>
            </div>
            <div class="text-center bg-amber-50 rounded-xl py-3 px-2">
                <p class="text-xs text-amber-500 mb-0.5">🌅 Pagi</p>
                <p class="font-bold text-gray-700" id="infPagi">–</p>
                <p class="text-xs text-gray-400">kal</p>
            </div>
            <div class="text-center bg-blue-50 rounded-xl py-3 px-2">
                <p class="text-xs text-blue-500 mb-0.5">☀️ Siang</p>
                <p class="font-bold text-gray-700" id="infSiang">–</p>
                <p class="text-xs text-gray-400">kal</p>
            </div>
            <div class="text-center bg-indigo-50 rounded-xl py-3 px-2">
                <p class="text-xs text-indigo-500 mb-0.5">🌙 Malam</p>
                <p class="font-bold text-gray-700" id="infMalam">–</p>
                <p class="text-xs text-gray-400">kal</p>
            </div></div>
    </div>

    @if($ukurTerkini)
        @php
            $badgeColor = match($kategori) {
                'Normal' => 'bg-emerald-100 text-emerald-700',
                'Kurus'  => 'bg-blue-100 text-blue-700',
                default  => 'bg-orange-100 text-orange-700',
            };
        @endphp
        @php
            $aturanLabel = match($kategori) {
                'Kurus' => 'Protein Sedang/Tinggi · Karbo Sedang/Tinggi · Lemak Sedang/Tinggi',
                'Gemuk' => 'Protein Sedang/Tinggi · Karbo Rendah/Sedang · Lemak Rendah/Sedang',
                default => 'Semua makanan seimbang direkomendasikan',
            };
        @endphp
        <div class="mt-4 pt-4 border-t border-gray-50 flex items-center gap-2 text-xs text-gray-400">
            <span>Status:</span>
            <span class="px-2 py-0.5 rounded-full font-semibold {{ $badgeColor }}">BMI {{ $bmi }} — {{ $kategori }}</span>
            <span class="text-gray-300">·</span>
            <span>Aturan: <strong class="text-gray-600">{{ $aturanLabel }}</strong></span>
        </div>
    @endif
</div>

{{-- Placeholder sebelum pilih aktivitas --}}
<div id="emptyState" class="flex flex-col items-center justify-center py-20 text-center">
    <div class="w-20 h-20 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
    </div>
    <p class="text-gray-500 font-medium">Pilih aktivitas fisik terlebih dahulu</p>
    <p class="text-gray-400 text-sm mt-1">Rekomendasi makanan akan menyesuaikan kebutuhan kalori Anda</p>
</div>

{{-- Perhitungan (diisi JavaScript) --}}
<div id="perhitunganContainer" class="hidden mb-6"></div>

{{-- Container rekomendasi (diisi JavaScript) --}}
<div id="rekomendasiContainer" class="hidden space-y-6"></div>

@endsection

@push('scripts')
<script>
const gender   = '{{ $gender }}';
const usia     = {{ $usia }};
const bb       = {{ $bb }};
const tb       = {{ $tb }};
const kategori = '{{ $kategori ?? '' }}';

const paValues = {
    sangat_ringan: 1.0,
    ringan:        gender === 'L' ? 1.11 : 1.12,
    aktif:         gender === 'L' ? 1.25 : 1.27,
    sangat_aktif:  gender === 'L' ? 1.48 : 1.45,
};

const porsi = { pagi: 0.30, siang: 0.40, malam: 0.30 };
const sesiLabel = { pagi: '🌅 Sarapan Pagi', siang: '☀️ Makan Siang', malam: '🌙 Makan Malam' };
const sesiColor = {
    pagi:  { bg: 'bg-amber-50',  border: 'border-amber-100',  badge: 'bg-amber-100 text-amber-700',   bar: 'bg-amber-400',  dot: 'bg-amber-400'  },
    siang: { bg: 'bg-blue-50',   border: 'border-blue-100',   badge: 'bg-blue-100 text-blue-700',     bar: 'bg-blue-400',   dot: 'bg-blue-400'   },
    malam: { bg: 'bg-indigo-50', border: 'border-indigo-100', badge: 'bg-indigo-100 text-indigo-700', bar: 'bg-indigo-400', dot: 'bg-indigo-400' },
};

// Semua makanan dengan skor (dari server)
const semuaMakanan = @json($makananJson);

let modeSajian = 'per_100g'; // default

function setSajian(mode) {
    modeSajian = mode;

    const btn100g   = document.getElementById('btn100g');
    const btnServing = document.getElementById('btnServing');

    if (mode === 'per_100g') {
        btn100g.className   = 'px-4 py-2 rounded-lg text-xs font-semibold transition-all bg-white text-emerald-700 shadow-sm';
        btnServing.className = 'px-4 py-2 rounded-lg text-xs font-semibold transition-all text-gray-500 hover:text-gray-700';
    } else {
        btnServing.className = 'px-4 py-2 rounded-lg text-xs font-semibold transition-all bg-white text-emerald-700 shadow-sm';
        btn100g.className    = 'px-4 py-2 rounded-lg text-xs font-semibold transition-all text-gray-500 hover:text-gray-700';
    }

    // Re-render jika aktivitas sudah dipilih
    const aktivitas = document.getElementById('selectAktivitas').value;
    if (aktivitas) tampilkanRekomendasi(aktivitas);
}

function makananTerfilter() {
    return semuaMakanan.filter(m => {
        if (modeSajian === 'per_100g') {
            return !m.sajian || m.sajian === 'Per 100g';
        } else {
            return m.sajian && m.sajian !== 'Per 100g';
        }
    });
}

function hitungTEE(pa) {
    if (!bb || !tb) return { tee: 0, total: 0 };
    let tee = 0;
    if (usia >= 19 && usia <= 55) {
        tee = gender === 'L'
            ? 662 - (9.53 * usia) + pa * (15.91 * bb + 539.6 * tb)
            : 354 - (6.91 * usia) + pa * (9.36  * bb + 726   * tb);
    } else if (usia >= 10) {
        tee = gender === 'L'
            ? 88.5 - (61.9 * usia) + pa * (26.7 * bb + 903 * tb) + 25
            : 135.3 - (30.8 * usia) + pa * (10  * bb + 934 * tb) + 25;
    } else {
        tee = gender === 'L'
            ? 88.5 - (61.9 * usia) + pa * (26.7 * bb + 903 * tb) + 20
            : 135.3 - (30.8 * usia) + pa * (10  * bb + 934 * tb) + 20;
    }
    return { tee: Math.round(tee), total: Math.round(tee * 1.1) };
}

// Aturan klasifikasi per kategori BMI
const ATURAN = {
    Kurus:  { protein: ['Sedang','Tinggi'], karbohidrat: ['Sedang','Tinggi'], lemak: ['Sedang','Tinggi'] },
    Normal: { protein: ['Rendah','Sedang','Tinggi'], karbohidrat: ['Rendah','Sedang','Tinggi'], lemak: ['Rendah','Sedang','Tinggi'] },
    Gemuk:  { protein: ['Sedang','Tinggi'], karbohidrat: ['Rendah','Sedang'], lemak: ['Rendah','Sedang'] },
};

// Hanya makanan yang memenuhi KETIGA syarat yang bisa direkomendasikan.
// Jika tidak lolos semua syarat → skor 0 (tidak akan dipilih).
function hitungSkorMakanan(makanan, sesiKalori) {
    const aturan = ATURAN[kategori] || ATURAN['Normal'];

    const lolos =
        aturan.protein.includes(makanan.protein) &&
        aturan.karbohidrat.includes(makanan.karbohidrat) &&
        aturan.lemak.includes(makanan.lemak);

    if (!lolos) return 0;

    // Diferensiasi antar makanan yang lolos: kedekatan kalori ke budget sesi
    const selisih     = Math.abs(makanan.kalori - sesiKalori);
    const kaloriScore = Math.max(0, 1 - selisih / sesiKalori);

    return kaloriScore * 100;
}


const levelClass = {
    Rendah: 'bg-emerald-50 text-emerald-600',
    Sedang: 'bg-amber-50 text-amber-600',
    Tinggi: 'bg-red-50 text-red-600',
};

function badgeMakro(label, nilai) {
    const cls = levelClass[nilai] || 'bg-gray-50 text-gray-500';
    return `<div class="${cls} rounded-xl py-2 px-1">
        <p class="text-xs opacity-60 mb-0.5">${label}</p>
        <p class="text-xs font-bold">${nilai}</p>
    </div>`;
}

function heartStyle(disukai) {
    return disukai
        ? 'color:#ef4444; fill:#ef4444;'
        : 'color:#d1d5db; fill:none;';
}

function renderKartu(makanan, rank, sesiKalori, skor, sesi) {
    const c         = sesiColor[sesi];
    const pctKalori = Math.round((makanan.kalori / sesiKalori) * 100);

    return `
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col gap-3">
            <div class="flex items-start justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-gray-100 text-gray-500 text-xs font-bold flex items-center justify-center shrink-0">${rank}</span>
                    <p class="font-semibold text-gray-800 text-sm leading-tight">${makanan.nama_makanan}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button onclick="toggleSuka(${makanan.id}, this)"
                        class="p-1.5 rounded-lg hover:bg-red-50 transition-colors"
                        title="${makanan.disukai ? 'Hapus dari favorit' : 'Tambah ke favorit'}">
                        <svg class="w-4 h-4" style="${heartStyle(makanan.disukai)}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                    <span class="text-xs font-bold px-2 py-1 rounded-lg ${c.badge}">${Math.round(skor)}%</span>
                </div>
            </div>
            <p class="text-xs text-gray-400 leading-relaxed">${makanan.deskripsi ?? ''}</p>
            <div class="flex items-center justify-between bg-gray-50 rounded-xl px-3 py-2">
                <span class="text-xs text-gray-400">Kalori</span>
                <div class="text-right">
                    <span class="text-sm font-bold text-orange-500">${makanan.kalori} kal</span>
                    <span class="text-xs text-gray-400 ml-1">(${pctKalori}% sesi)</span>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-2 text-center">
                ${badgeMakro('Karbo', makanan.karbohidrat)}
                ${badgeMakro('Protein', makanan.protein)}
                ${badgeMakro('Lemak', makanan.lemak)}
            </div>
        </div>`;
}


function fmt(n) { return n.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }

function renderPerhitungan(pa, labelPA, tee, total) {
    if (!bb || !tb) return '';

    const tinggiCm  = Math.round(tb * 100);
    const bmiVal    = bb / (tb * tb);
    const bmiLabel  = bmiVal < 18 ? 'Kurus' : bmiVal <= 25 ? 'Normal' : 'Gemuk (Lebih)';
    const bmiKlasif = bmiVal < 18 ? 'karena < 18' : bmiVal <= 25 ? 'karena 18–25' : 'karena > 25';

    // TEE langkah per langkah
    let teeStep1Rumus, teeStep1Rinci, teeStep1Hasil;
    if (usia >= 19 && usia <= 55) {
        if (gender === 'L') {
            const a = 9.53 * usia, b = 15.91 * bb, c = 539.6 * tb;
            teeStep1Rumus  = `[662 − (9.53 × ${usia}) + ${pa} × (15.91 × ${bb} + 539.6 × ${fmt(tb)})]`;
            teeStep1Rinci  = `662 − ${fmt(a)} + (${fmt(b)} + ${fmt(c)})`;
            teeStep1Hasil  = `${fmt(662 - a)} + ${fmt(b + c)} = ${fmt(tee)}`;
        } else {
            const a = 6.91 * usia, b = 9.36 * bb, c = 726 * tb;
            teeStep1Rumus  = `[354 − (6.91 × ${usia}) + ${pa} × (9.36 × ${bb} + 726 × ${fmt(tb)})]`;
            teeStep1Rinci  = `354 − ${fmt(a)} + (${fmt(b)} + ${fmt(c)})`;
            teeStep1Hasil  = `${fmt(354 - a)} + ${fmt(b + c)} = ${fmt(tee)}`;
        }
    } else {
        teeStep1Rumus = '–'; teeStep1Rinci = '–'; teeStep1Hasil = fmt(tee);
    }

    const karbo   = fmt((total * 0.70) / 4);
    const protein = fmt((total * 0.15) / 4);
    const lemak   = fmt((total * 0.15) / 9);

    return `
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Rincian Perhitungan</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            {{-- A. BMI --}}
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">A. Body Mass Index</p>
                <div class="space-y-1.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Rumus</span>
                        <span class="font-mono text-gray-700">${bb} / (${fmt(tb)} × ${fmt(tb)})</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Hasil</span>
                        <span class="font-bold text-gray-800">${fmt(bmiVal)} kg/m²</span>
                    </div>
                    <div class="flex justify-between items-center pt-1 border-t border-gray-200 mt-1">
                        <span class="text-gray-400">Klasifikasi</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                            ${bmiVal < 18 ? 'bg-blue-100 text-blue-700' : bmiVal <= 25 ? 'bg-emerald-100 text-emerald-700' : 'bg-orange-100 text-orange-700'}">
                            ${bmiLabel}
                        </span>
                    </div>
                    <p class="text-xs text-gray-400">${bmiKlasif}</p>
                </div>
            </div>

            {{-- B. TEE --}}
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">B. Total Energy Expenditure</p>
                <p class="text-xs text-gray-400 mb-2">Rumus ${gender === 'L' ? 'laki-laki' : 'perempuan'} dewasa · PA = ${pa} (${labelPA})</p>
                <div class="space-y-1.5 text-xs font-mono text-gray-600 bg-white rounded-lg p-3 border border-gray-100">
                    <p class="text-gray-400">Langkah 1 (TEE Dasar):</p>
                    <p>${teeStep1Rumus}</p>
                    <p class="text-gray-400">= ${teeStep1Rinci}</p>
                    <p class="text-gray-400">= ${teeStep1Hasil} Kal</p>
                    <p class="text-gray-400 mt-2">Langkah 2 (Total +10%):</p>
                    <p>${fmt(tee)} + (0.1 × ${fmt(tee)})</p>
                    <p class="font-bold text-emerald-600">= ${fmt(total)} Kalori</p>
                </div>
            </div>

            {{-- C. Gizi Makro --}}
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">C. Gizi Makro Harian</p>
                <p class="text-xs text-gray-400 mb-2">Rasio 70% Karbo · 15% Protein · 15% Lemak</p>
                <div class="space-y-2">
                    <div class="bg-blue-50 rounded-lg p-2.5">
                        <p class="text-xs text-gray-400">Karbohidrat (70%)</p>
                        <p class="text-xs font-mono text-gray-500">(${fmt(total)} × 0.70) / 4</p>
                        <p class="font-bold text-blue-600 text-sm">${karbo} gram</p>
                    </div>
                    <div class="bg-emerald-50 rounded-lg p-2.5">
                        <p class="text-xs text-gray-400">Protein (15%)</p>
                        <p class="text-xs font-mono text-gray-500">(${fmt(total)} × 0.15) / 4</p>
                        <p class="font-bold text-emerald-600 text-sm">${protein} gram</p>
                    </div>
                    <div class="bg-orange-50 rounded-lg p-2.5">
                        <p class="text-xs text-gray-400">Lemak (15%)</p>
                        <p class="text-xs font-mono text-gray-500">(${fmt(total)} × 0.15) / 9</p>
                        <p class="font-bold text-orange-500 text-sm">${lemak} gram</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- D. Distribusi Kalori per Sesi --}}
        <div class="mt-4 pt-4 border-t border-gray-100">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">D. Distribusi Kalori per Sesi Makan</p>
            <div class="grid grid-cols-4 gap-3">
                ${[
                    { sesi: 'Pagi',  emoji: '🌅', pct: 30, color: 'amber'  },
                    { sesi: 'Siang', emoji: '☀️', pct: 40, color: 'blue'   },
                    { sesi: 'Malam', emoji: '🌙', pct: 30, color: 'indigo' },
                ].map(s => {
                    const kal = Math.round(total * s.pct / 100);
                    return `
                    <div class="bg-${s.color}-50 rounded-xl p-3">
                        <p class="text-xs text-gray-400 mb-1">${s.emoji} ${s.sesi} (${s.pct}%)</p>
                        <p class="text-xs font-mono text-gray-500">${s.pct}% × ${fmt(total)}</p>
                        <p class="font-bold text-${s.color}-600 text-base mt-1">${kal} kal</p>
                    </div>`;
                }).join('')}
            </div>
        </div>

    </div>`;
}

function tampilkanRekomendasi(aktivitas) {
    const pa             = paValues[aktivitas];
    const { tee, total } = hitungTEE(pa);

    // Update TEE summary
    document.getElementById('infTee').textContent   = tee || '–';
    document.getElementById('infTotal').textContent = total || '–';
    document.getElementById('infPagi').textContent  = total ? Math.round(total * 0.30) : '–';
    document.getElementById('infSiang').textContent = total ? Math.round(total * 0.40) : '–';
    document.getElementById('infMalam').textContent = total ? Math.round(total * 0.30) : '–';
    document.getElementById('teeSummary').classList.remove('hidden');

    // Hitung top 1 per sesi
    const hasilSesi = {};
    const makanan   = makananTerfilter();
    ['pagi', 'siang', 'malam'].forEach(sesi => {
        const sesiKalori = total ? Math.round(total * porsi[sesi]) : 500;
        const lolos = makanan
            .filter(m => m.waktu_makan === sesi)
            .map(m => ({ makanan: m, skor: hitungSkorMakanan(m, sesiKalori) }))
            .filter(item => item.skor > 0);

        // Acak (Fisher-Yates) lalu ambil 3
        for (let i = lolos.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [lolos[i], lolos[j]] = [lolos[j], lolos[i]];
        }
        const scored = lolos.slice(0, 3);
        hasilSesi[sesi] = { scored, sesiKalori };
    });

    // Render pagi | siang | malam dalam satu baris
    const htmlRekomendasi = `
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            ${['pagi', 'siang', 'malam'].map(sesi => {
                const { scored, sesiKalori } = hasilSesi[sesi];
                const c = sesiColor[sesi];
                const kartuList = scored.length
                    ? scored.map((item, i) => renderKartu(item.makanan, i + 1, sesiKalori, item.skor, sesi)).join('')
                    : `<div class="bg-white rounded-2xl border border-gray-100 p-6 text-center text-sm text-gray-400">Tidak ada makanan yang memenuhi semua syarat nutrisi untuk kategori ini</div>`;
                return `
                    <div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-2 h-2 rounded-full ${c.dot}"></span>
                            <h3 class="font-semibold text-gray-800 text-sm">${sesiLabel[sesi]}</h3>
                            <span class="text-xs px-2 py-0.5 rounded-full ${c.badge}">${sesiKalori} kal</span>
                        </div>
                        <div class="flex flex-col gap-3">${kartuList}</div>
                    </div>`;
            }).join('')}
        </div>`;

    document.getElementById('rekomendasiContainer').innerHTML = htmlRekomendasi;
    const labelPA = { sangat_ringan: 'Sangat Ringan', ringan: 'Ringan', aktif: 'Aktif', sangat_aktif: 'Sangat Aktif' }[aktivitas];
    document.getElementById('perhitunganContainer').innerHTML = renderPerhitungan(pa, labelPA, tee, total);
    document.getElementById('perhitunganContainer').classList.remove('hidden');
    document.getElementById('emptyState').classList.add('hidden');
    document.getElementById('rekomendasiContainer').classList.remove('hidden');
}

document.getElementById('selectAktivitas').addEventListener('change', e => {
    if (e.target.value) tampilkanRekomendasi(e.target.value);
});

const csrfToken = '{{ csrf_token() }}';
const sukaUrl   = id => '{{ route('makanan.suka', ['makanan' => '__ID__']) }}'.replace('__ID__', id);

async function toggleSuka(id, btn) {
    try {
        const res  = await fetch(sukaUrl(id), {
            method:  'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        });
        const data = await res.json();

        const svg = btn.querySelector('svg');
        svg.setAttribute('style', heartStyle(data.disukai));
        btn.title = data.disukai ? 'Hapus dari favorit' : 'Tambah ke favorit';

        // Sinkron state di semuaMakanan agar re-render tetap konsisten
        const m = semuaMakanan.find(m => m.id === id);
        if (m) m.disukai = data.disukai;
    } catch (e) {
        console.error('Gagal toggle favorit', e);
    }
}
</script>
@endpush
