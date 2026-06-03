@extends('layouts.app')
@section('title', 'Monitoring')

@section('content')

@php
    $user      = auth()->user();
    $usia      = $user->tgl_lahir?->age ?? 0;
    $gender    = $user->jenis_kel ?? 'L';
    $bb        = $ukurTerkini?->berat ?? 0;
    $tb        = $ukurTerkini ? $ukurTerkini->tinggi / 100 : 0;
    $bmi       = $ukurTerkini?->bmi ?? 0;
    $kategori  = $ukurTerkini?->kategori?->kategori_bmi ?? '-';
    $tensiKon  = $ukurTerkini?->tensi_kon ?? '-';
    $tensiRel  = $ukurTerkini?->tensi_rel ?? '-';

    // TEE default (Sangat Ringan PA=1.0)
    $paDefault = 1.0;
    if ($usia >= 19) {
        $teeDefault = $gender === 'L'
            ? 662 - (9.53 * $usia) + $paDefault * (15.91 * $bb + 539.6 * $tb)
            : 354 - (6.91 * $usia) + $paDefault * (9.36 * $bb + 726 * $tb);
    } elseif ($usia >= 10) {
        $teeDefault = $gender === 'L'
            ? 88.5 - (61.9 * $usia) + $paDefault * (26.7 * $bb + 903 * $tb) + 25
            : 135.3 - (30.8 * $usia) + $paDefault * (10 * $bb + 934 * $tb) + 25;
    } else {
        $teeDefault = $gender === 'L'
            ? 88.5 - (61.9 * $usia) + $paDefault * (26.7 * $bb + 903 * $tb) + 20
            : 135.3 - (30.8 * $usia) + $paDefault * (10 * $bb + 934 * $tb) + 20;
    }
    $totalDefault = $teeDefault * 1.1;

    $bmiColor = match($kategori) {
        'Normal' => ['ring' => 'ring-emerald-400', 'text' => 'text-emerald-600', 'bg' => 'bg-emerald-50', 'badge' => 'bg-emerald-100 text-emerald-700'],
        'Kurus'  => ['ring' => 'ring-blue-400',    'text' => 'text-blue-600',    'bg' => 'bg-blue-50',    'badge' => 'bg-blue-100 text-blue-700'],
        default  => ['ring' => 'ring-orange-400',   'text' => 'text-orange-600',  'bg' => 'bg-orange-50',  'badge' => 'bg-orange-100 text-orange-700'],
    };

    $tensiStatus = ($tensiKon !== '-') ? ($tensiKon < 120 && $tensiRel < 80 ? 'Normal' : ($tensiKon < 130 ? 'Elevated' : 'Tinggi')) : null;
    $tensiBadge  = match($tensiStatus) { 'Normal' => 'bg-emerald-100 text-emerald-700', 'Elevated' => 'bg-yellow-100 text-yellow-700', default => 'bg-red-100 text-red-700' };
@endphp

{{-- Stat Cards Grid --}}
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-6">

    {{-- BMI --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex items-center gap-3 px-4 py-4">
        <div class="w-10 h-10 rounded-xl {{ $bmiColor['bg'] }} flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 {{ $bmiColor['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-gray-400 mb-0.5 truncate">BMI</p>
            <p class="text-xl font-bold {{ $bmiColor['text'] }} leading-none">{{ $bmi ?: '–' }}</p>
            <p class="text-xs text-gray-400">kg/m²</p>
            @if($kategori !== '-')
                <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $bmiColor['badge'] }} mt-1 inline-block">{{ $kategori }}</span>
            @endif
        </div>
    </div>

    {{-- Berat --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex items-center gap-3 px-4 py-4">
        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-gray-400 mb-0.5 truncate">Berat Badan</p>
            <p class="text-xl font-bold text-gray-800 leading-none">{{ $bb ?: '–' }}</p>
            <p class="text-xs text-gray-400">kg</p>
        </div>
    </div>

    {{-- Tinggi --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex items-center gap-3 px-4 py-4">
        <div class="w-10 h-10 rounded-xl bg-teal-50 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-gray-400 mb-0.5 truncate">Tinggi Badan</p>
            <p class="text-xl font-bold text-gray-800 leading-none">{{ $ukurTerkini?->tinggi ?: '–' }}</p>
            <p class="text-xs text-gray-400">cm</p>
        </div>
    </div>

    {{-- Kalori --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex items-center gap-3 px-4 py-4">
        <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-gray-400 mb-0.5 truncate">Kebutuhan Kalori</p>
            <p class="text-xl font-bold text-purple-600 leading-none" id="cardKalori">{{ $bb ? round($totalDefault) : '–' }}</p>
            <p class="text-xs text-gray-400">kal/hari</p>
        </div>
    </div>

    {{-- Tensi --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex items-center gap-3 px-4 py-4 col-span-2 sm:col-span-1">
        <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-gray-400 mb-0.5 truncate">Tekanan Darah</p>
            <p class="text-xl font-bold text-gray-800 leading-none">{{ $tensiKon }}<span class="text-sm font-normal text-gray-400">/{{ $tensiRel }}</span></p>
            <p class="text-xs text-gray-400">mmHg</p>
            @if($tensiStatus)
                <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $tensiBadge }} mt-1 inline-block">{{ $tensiStatus }}</span>
            @endif
        </div>
    </div>

</div>

{{-- Charts Row --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

    {{-- Grafik Berat Badan --}}
    <div class="col-span-1 lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="mb-4">
            <h3 class="font-semibold text-gray-800">Progress Berat Badan</h3>
            <p class="text-xs text-gray-400 mt-0.5">Data terakhir per hari (kg)</p>
        </div>
        @if($logUkur->isEmpty())
            <div class="flex items-center justify-center h-40 text-sm text-gray-400">Belum ada data log</div>
        @else
            <canvas id="chartBerat" height="110"></canvas>
        @endif
    </div>

    {{-- Grafik Tensi --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <div class="mb-4">
            <h3 class="font-semibold text-gray-800">Tekanan Darah</h3>
            <p class="text-xs text-gray-400 mt-0.5">Sistolik & Diastolik (mmHg)</p>
        </div>
        @if($logUkur->isEmpty())
            <div class="flex items-center justify-center h-40 text-sm text-gray-400">Belum ada data log</div>
        @else
            <canvas id="chartTensi" height="220"></canvas>
        @endif
    </div>

</div>

{{-- TEE Card --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-6">
    <div class="flex flex-col lg:flex-row items-start gap-6">

        {{-- Kiri: info TEE --}}
        <div class="flex-1 w-full">
            <h3 class="font-semibold text-gray-800 mb-1">Total Energy Expenditure (TEE)</h3>
            <p class="text-xs text-gray-400 mb-4">Estimasi kebutuhan energi harian berdasarkan profil & aktivitas fisik</p>

            <div class="grid grid-cols-3 gap-3">
                <div class="bg-purple-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-1">TEE Dasar</p>
                    <p class="text-xl font-bold text-purple-600" id="teeNilai">{{ $bb ? round($teeDefault) : '–' }}</p>
                    <p class="text-xs text-gray-400">kalori</p>
                </div>
                <div class="bg-emerald-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-1">Total</p>
                    <p class="text-xl font-bold text-emerald-600" id="teeTotal">{{ $bb ? round($totalDefault) : '–' }}</p>
                    <p class="text-xs text-gray-400">kal (+10%)</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-1">Koef. PA</p>
                    <p class="text-xl font-bold text-gray-700" id="teePA">1.0</p>
                    <p class="text-xs text-gray-400 truncate" id="teeLabelPA">Sangat Ringan</p>
                </div>
            </div>

            {{-- Gizi Makro --}}
            <div class="mt-3 grid grid-cols-3 gap-2">
                <div class="border border-gray-100 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-1 leading-tight">Karbo (70%)</p>
                    <p class="font-bold text-gray-700" id="teeKarbo">–</p>
                    <p class="text-xs text-gray-400">gram</p>
                </div>
                <div class="border border-gray-100 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-1 leading-tight">Protein (15%)</p>
                    <p class="font-bold text-gray-700" id="teeProtein">–</p>
                    <p class="text-xs text-gray-400">gram</p>
                </div>
                <div class="border border-gray-100 rounded-xl p-3 text-center">
                    <p class="text-xs text-gray-400 mb-1 leading-tight">Lemak (15%)</p>
                    <p class="font-bold text-gray-700" id="teeLemak">–</p>
                    <p class="text-xs text-gray-400">gram</p>
                </div>
            </div>
        </div>

        {{-- Kanan: dropdown aktivitas --}}
        <div class="w-full lg:w-64 shrink-0">
            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Aktivitas Fisik</label>
            <select id="selectAktivitas"
                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white mb-4">
                <option value="sangat_ringan">Sangat Ringan</option>
                <option value="ringan">Ringan</option>
                <option value="aktif">Aktif</option>
                <option value="sangat_aktif">Sangat Aktif</option>
            </select>

            <div class="space-y-2 text-xs">
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <span class="text-gray-400">Sangat Ringan</span>
                    <span class="font-medium text-gray-600">PA = 1.0</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <span class="text-gray-400">Ringan</span>
                    <span class="font-medium text-gray-600">PA = {{ $gender === 'L' ? '1.11' : '1.12' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-50">
                    <span class="text-gray-400">Aktif</span>
                    <span class="font-medium text-gray-600">PA = {{ $gender === 'L' ? '1.25' : '1.27' }}</span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-gray-400">Sangat Aktif</span>
                    <span class="font-medium text-gray-600">PA = {{ $gender === 'L' ? '1.48' : '1.45' }}</span>
                </div>
            </div>

            <div class="mt-4 p-3 bg-gray-50 rounded-xl text-xs text-gray-400">
                <p class="font-medium text-gray-600 mb-1">Profil Kalkulasi</p>
                <p>Usia: {{ $usia }} tahun</p>
                <p>Jenis Kelamin: {{ $gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                <p>BB: {{ $bb }} kg · TB: {{ $ukurTerkini?->tinggi ?? '-' }} cm</p>
            </div>
        </div>

    </div>
</div>

{{-- Log Semua --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-4 border-b border-gray-100">
        <div>
            <h3 class="font-semibold text-gray-800">Log Semua Pengukuran</h3>
            <p class="text-xs text-gray-400 mt-0.5">Riwayat lengkap data masuk dari IoT</p>
        </div>
        <span class="text-xs px-3 py-1.5 rounded-full bg-gray-100 text-gray-500 font-medium">
            {{ $logSemua->total() }} data
        </span>
    </div>

    @forelse($logSemua as $log)
        @php
            $kat = $log->kategori?->kategori_bmi ?? '-';
            $badgeKat = match($kat) {
                'Normal'  => 'bg-emerald-100 text-emerald-700',
                'Kurus'   => 'bg-blue-100 text-blue-700',
                default   => 'bg-orange-100 text-orange-700',
            };
        @endphp

        {{-- Mobile card (hidden on md+) --}}
        <div class="md:hidden px-4 py-3 border-b border-gray-50 last:border-b-0">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <p class="text-sm font-semibold text-gray-800">{{ $log->tgl_ukur->format('d M Y') }}</p>
                    <p class="text-xs text-gray-400">{{ $log->created_at->format('H:i') }} WITA</p>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $badgeKat }}">{{ $kat }}</span>
            </div>
            <div class="grid grid-cols-4 gap-2">
                <div class="bg-gray-50 rounded-xl p-2 text-center">
                    <p class="text-xs text-gray-400 mb-0.5">Berat</p>
                    <p class="text-sm font-bold text-gray-700">{{ $log->berat }}</p>
                    <p class="text-xs text-gray-400">kg</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-2 text-center">
                    <p class="text-xs text-gray-400 mb-0.5">Tinggi</p>
                    <p class="text-sm font-bold text-gray-700">{{ $log->tinggi }}</p>
                    <p class="text-xs text-gray-400">cm</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-2 text-center">
                    <p class="text-xs text-gray-400 mb-0.5">BMI</p>
                    <p class="text-sm font-bold text-gray-700">{{ number_format($log->bmi, 1) }}</p>
                    <p class="text-xs text-gray-400">kg/m²</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-2 text-center">
                    <p class="text-xs text-gray-400 mb-0.5">Tensi</p>
                    <p class="text-sm font-bold text-gray-700">{{ $log->tensi_kon }}/{{ $log->tensi_rel }}</p>
                    <p class="text-xs text-gray-400">mmHg</p>
                </div>
            </div>
        </div>

    @empty
        <div class="md:hidden px-5 py-10 text-center text-sm text-gray-400">Belum ada data pengukuran</div>
    @endforelse

    {{-- Desktop table (hidden on mobile) --}}
    <div class="hidden md:block">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal & Jam</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Berat</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tinggi</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">BMI</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tensi</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($logSemua as $log)
                    @php
                        $kat = $log->kategori?->kategori_bmi ?? '-';
                        $badgeKat = match($kat) {
                            'Normal'  => 'bg-emerald-100 text-emerald-700',
                            'Kurus'   => 'bg-blue-100 text-blue-700',
                            default   => 'bg-orange-100 text-orange-700',
                        };
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-3.5">
                            <p class="text-sm font-medium text-gray-700">{{ $log->tgl_ukur->format('d M Y') }}</p>
                            <p class="text-xs text-gray-400">{{ $log->created_at->format('H:i') }} WITA</p>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="font-semibold text-gray-700">{{ $log->berat }}</span>
                            <span class="text-xs text-gray-400"> kg</span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="font-semibold text-gray-700">{{ $log->tinggi }}</span>
                            <span class="text-xs text-gray-400"> cm</span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="font-bold text-gray-800">{{ number_format($log->bmi, 1) }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="text-gray-700">{{ $log->tensi_kon }}/{{ $log->tensi_rel }}</span>
                            <span class="text-xs text-gray-400"> mmHg</span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $badgeKat }}">{{ $kat }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada data pengukuran</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logSemua->hasPages())
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 px-5 py-4 border-t border-gray-100">
            <p class="text-xs text-gray-400">
                Menampilkan {{ $logSemua->firstItem() }}–{{ $logSemua->lastItem() }} dari {{ $logSemua->total() }} data
            </p>
            <div class="flex items-center gap-1.5 flex-wrap justify-center">
                @if($logSemua->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg border border-gray-100 text-xs text-gray-300 cursor-not-allowed">Sebelumnya</span>
                @else
                    <a href="{{ $logSemua->previousPageUrl() }}"
                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-gray-50 transition-colors">Sebelumnya</a>
                @endif

                @foreach($logSemua->getUrlRange(1, $logSemua->lastPage()) as $page => $url)
                    <a href="{{ $url }}"
                       class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-medium transition-colors
                              {{ $page === $logSemua->currentPage() ? 'bg-emerald-600 text-white' : 'border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($logSemua->hasMorePages())
                    <a href="{{ $logSemua->nextPageUrl() }}"
                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-gray-50 transition-colors">Berikutnya</a>
                @else
                    <span class="px-3 py-1.5 rounded-lg border border-gray-100 text-xs text-gray-300 cursor-not-allowed">Berikutnya</span>
                @endif
            </div>
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const gender = '{{ $gender }}';
const usia   = {{ $usia }};
const bb     = {{ $bb }};
const tb     = {{ $tb }};

// PA values per gender
const paValues = {
    sangat_ringan: 1.0,
    ringan:        gender === 'L' ? 1.11 : 1.12,
    aktif:         gender === 'L' ? 1.25 : 1.27,
    sangat_aktif:  gender === 'L' ? 1.48 : 1.45,
};
const paLabels = { sangat_ringan: 'Sangat Ringan', ringan: 'Ringan', aktif: 'Aktif', sangat_aktif: 'Sangat Aktif' };

function hitungTEE(pa) {
    if (!bb || !tb) return { tee: 0, total: 0 };
    let tee = 0;
    if (usia >= 19) {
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

function updateTEE(aktivitas) {
    const pa      = paValues[aktivitas];
    const { tee, total } = hitungTEE(pa);

    document.getElementById('teeNilai').textContent   = tee   || '–';
    document.getElementById('teeTotal').textContent   = total || '–';
    document.getElementById('cardKalori').textContent = total || '–';
    document.getElementById('teePA').textContent      = pa.toFixed(2);
    document.getElementById('teeLabelPA').textContent = paLabels[aktivitas];

    if (total) {
        document.getElementById('teeKarbo').textContent   = Math.round((total * 0.70) / 4);
        document.getElementById('teeProtein').textContent = Math.round((total * 0.15) / 4);
        document.getElementById('teeLemak').textContent   = Math.round((total * 0.15) / 9);
    }
}

document.getElementById('selectAktivitas').addEventListener('change', e => updateTEE(e.target.value));
updateTEE('sangat_ringan');

@if($logUkur->isNotEmpty())
const labels  = @json($logUkur->pluck('tgl_ukur')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M')));
const berats  = @json($logUkur->pluck('berat'));
const sistols = @json($logUkur->pluck('tensi_kon'));
const diastols= @json($logUkur->pluck('tensi_rel'));

// Chart Berat Badan
new Chart(document.getElementById('chartBerat'), {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Berat (kg)',
            data: berats,
            borderColor: '#8b5cf6',
            backgroundColor: 'rgba(139,92,246,0.08)',
            pointBackgroundColor: '#8b5cf6',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            borderWidth: 2.5,
            tension: 0.4,
            fill: true,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.y} kg` } } },
        scales: {
            y: { grid: { color: '#f3f4f6' }, ticks: { color: '#9ca3af', font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { color: '#9ca3af', font: { size: 11 } } },
        }
    }
});

// Chart Tensi (Bar) — 10 data terakhir
const tensiLabels  = labels.slice(-10);
const tensiSistols = sistols.slice(-10);
const tensiDiastols= diastols.slice(-10);

new Chart(document.getElementById('chartTensi'), {
    type: 'bar',
    data: {
        labels: tensiLabels,
        datasets: [
            {
                label: 'Sistolik',
                data: tensiSistols,
                backgroundColor: 'rgba(239,68,68,0.7)',
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Diastolik',
                data: tensiDiastols,
                backgroundColor: 'rgba(251,146,60,0.7)',
                borderRadius: 6,
                borderSkipped: false,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, color: '#6b7280', boxWidth: 12 } },
            tooltip: { callbacks: { label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y} mmHg` } },
        },
        scales: {
            y: { min: 40, grid: { color: '#f3f4f6' }, ticks: { color: '#9ca3af', font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { color: '#9ca3af', font: { size: 11 } } },
        }
    }
});
@endif
</script>
@endpush
