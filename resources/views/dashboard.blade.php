@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

    {{-- Greeting --}}
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800">
            Halo, {{ auth()->user()->name }} 👋
        </h2>
        <p class="text-gray-500 mt-1 text-sm">
            Berikut ringkasan kesehatan Anda hari ini.
        </p>
    </div>

    {{-- Admin stats --}}
    @if(auth()->user()->isAdmin() && !empty($stats))
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_pengguna'] }}</p>
                    <p class="text-sm text-gray-500">Total Pengguna</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_makanan'] }}</p>
                    <p class="text-sm text-gray-500">Data Makanan</p>
                </div>
            </div>
        </div>
    @endif

    {{-- Main grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- BMI Card --}}
        <div class="col-span-1 lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-gray-800">Pengukuran Terakhir</h3>
                @if($ukurTerkini)
                    <span class="text-xs text-gray-400">{{ $ukurTerkini->tgl_ukur->format('d M Y') }}</span>
                @endif
            </div>

            @if($ukurTerkini)
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    {{-- BMI --}}
                    @php
                        $bmi = $ukurTerkini->bmi;
                        $kategori = $ukurTerkini->kategori->kategori_bmi ?? '-';
                        $bmiColor = match($kategori) {
                            'Normal' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'badge' => 'bg-emerald-100 text-emerald-700'],
                            'Kurus'  => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'badge' => 'bg-blue-100 text-blue-700'],
                            default  => ['bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'badge' => 'bg-orange-100 text-orange-700'],
                        };
                    @endphp
                    <div class="{{ $bmiColor['bg'] }} rounded-xl p-4 col-span-1 flex flex-col items-center justify-center text-center">
                        <p class="text-4xl font-bold {{ $bmiColor['text'] }}">{{ $bmi }}</p>
                        <p class="text-xs text-gray-500 mt-1">BMI (kg/m²)</p>
                        <span class="mt-2 text-xs font-semibold px-3 py-1 rounded-full {{ $bmiColor['badge'] }}">
                            {{ $kategori }}
                        </span>
                    </div>

                    {{-- Stats --}}
                    <div class="col-span-1 sm:col-span-2 grid grid-cols-2 gap-3">
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-400 mb-1">Berat Badan</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $ukurTerkini->berat }}</p>
                            <p class="text-xs text-gray-400">kg</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-400 mb-1">Tinggi Badan</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $ukurTerkini->tinggi }}</p>
                            <p class="text-xs text-gray-400">cm</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-400 mb-1">Tensi Sistolik</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $ukurTerkini->tensi_kon }}</p>
                            <p class="text-xs text-gray-400">mmHg</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4">
                            <p class="text-xs text-gray-400 mb-1">Tensi Diastolik</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $ukurTerkini->tensi_rel }}</p>
                            <p class="text-xs text-gray-400">mmHg</p>
                        </div>
                    </div>
                </div>

                @if($ukurTerkini->kategori?->tips)
                    <div class="mt-4 bg-amber-50 border border-amber-100 rounded-xl p-4 flex gap-3">
                        <svg class="w-5 h-5 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm text-amber-800">{{ $ukurTerkini->kategori->tips }}</p>
                    </div>
                @endif

            @else
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Belum ada data pengukuran</p>
                    <p class="text-gray-400 text-xs mt-1">Data akan muncul otomatis setelah Arduino mengirim pengukuran</p>
                </div>
            @endif

            {{-- Banner Rekomendasi --}}
            <div class="mt-5 pt-5 border-t border-gray-100">
                <div class="bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl p-5 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-white font-semibold text-sm">Rekomendasi Makanan</p>
                        <p class="text-emerald-100 text-xs mt-0.5">
                            @php
                                $labelRekomendasi = match($ukurTerkini?->kategori?->kategori_bmi) {
                                    'Gemuk' => 'Pilihan rendah lemak & karbo sesuai BMI kamu',
                                    'Kurus' => 'Pilihan tinggi kalori untuk menambah massa tubuh',
                                    default => 'Pilihan bergizi seimbang untuk menjaga berat ideal',
                                };
                            @endphp
                            {{ $labelRekomendasi }}
                        </p>
                    </div>
                    <a href="{{ route('rekomendasi') }}"
                       class="flex-shrink-0 flex items-center gap-2 px-4 py-2 rounded-xl bg-white/20 hover:bg-white/30 text-white text-xs font-semibold transition-colors backdrop-blur-sm">
                        Lihat Rekomendasi
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Tren BMI --}}
            <div class="mt-5 pt-5 border-t border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-sm font-semibold text-gray-700">Tren Body Mass Index</p>
                        <p class="text-xs text-gray-400 mt-0.5">Data terakhir per hari dari pengukuran IoT</p>
                    </div>
                    @if($trenBmi->isNotEmpty())
                        <div class="flex items-center gap-3 text-xs text-gray-400">
                            <span class="flex items-center gap-1.5">
                                <span class="w-3 h-0.5 bg-emerald-500 inline-block rounded"></span> Normal
                            </span>
                            <span class="flex items-center gap-1.5">
                                <span class="w-3 h-0.5 bg-orange-400 inline-block rounded"></span> Di luar normal
                            </span>
                        </div>
                    @endif
                </div>

                @if($trenBmi->isEmpty())
                    <div class="flex flex-col items-center justify-center py-6 text-center">
                        <svg class="w-8 h-8 text-gray-200 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                        </svg>
                        <p class="text-xs text-gray-400">Belum ada data tren</p>
                    </div>
                @else
                    <canvas id="chartBmi" height="100"></canvas>
                @endif
            </div>
        </div>

        {{-- Tips Kesehatan --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col">
            <div class="flex items-center justify-between mb-1">
                <h3 class="font-semibold text-gray-800">Tips Kesehatan Hari Ini</h3>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.blog.index') }}" class="text-xs text-emerald-600 hover:underline">Kelola</a>
                @endif
            </div>
            <p class="text-xs text-gray-400 mb-5">Artikel kesehatan dari sumber resmi pemerintah</p>

            <div class="space-y-3 flex-1">
                @forelse($tipsBlog as $blog)
                    <a href="{{ $blog->url }}" target="_blank"
                       class="flex items-start gap-3 p-3 rounded-xl bg-gray-50 hover:bg-emerald-50 transition-colors group">
                        <div class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-gray-700 leading-snug group-hover:text-emerald-700 transition-colors line-clamp-1">
                                {{ $blog->title }}
                            </p>
                            <p class="text-xs text-gray-400 leading-relaxed mt-0.5 line-clamp-2">
                                {{ $blog->short_desc }}
                            </p>
                        </div>
                        <svg class="w-3.5 h-3.5 text-gray-300 group-hover:text-emerald-500 flex-shrink-0 mt-1 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">Belum ada artikel kesehatan.</p>
                @endforelse
            </div>

            {{-- Log IoT --}}
            <div class="mt-5 pt-5 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Log Pengukuran IoT</p>

                @if($riwayatUkur->isEmpty())
                    <p class="text-xs text-gray-400 text-center py-4">Belum ada data masuk</p>
                @else
                    <div class="space-y-2">
                        @foreach($riwayatUkur as $log)
                            @php
                                $kat = $log->kategori->kategori_bmi ?? '-';
                                $dot = match($kat) {
                                    'Normal' => 'bg-emerald-400',
                                    'Kurus'  => 'bg-blue-400',
                                    default  => 'bg-orange-400',
                                };
                            @endphp
                            <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors">
                                <span class="w-2 h-2 rounded-full {{ $dot }} shrink-0"></span>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-semibold text-gray-700">BMI {{ $log->bmi }}
                                        <span class="font-normal text-gray-400">— {{ $kat }}</span>
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        Berat {{ $log->berat }} kg · Tinggi {{ $log->tinggi }} cm ·
                                        Tensi {{ $log->tensi_kon }}/{{ $log->tensi_rel }} mmHg
                                    </p>
                                </div>
                                <span class="text-xs text-gray-400 shrink-0 text-right leading-tight">
                                    <span class="block">{{ $log->tgl_ukur->format('d/m/Y') }}</span>
                                    <span class="block">{{ $log->created_at->format('H:i') }}</span>
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>

@endsection

@push('scripts')
@if($trenBmi->isNotEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const labels = @json($trenBmi->pluck('tgl_ukur')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M')));
    const values = @json($trenBmi->pluck('bmi'));

    const pointColors = values.map(v => (v >= 18 && v <= 25) ? '#10b981' : '#fb923c');

    const yMin = Math.floor(Math.min(...values) - 1.5);
    const yMax = Math.ceil(Math.max(...values) + 1.5);

    new Chart(document.getElementById('chartBmi'), {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'BMI',
                data: values,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,0.08)',
                pointBackgroundColor: pointColors,
                pointBorderColor: pointColors,
                pointRadius: 5,
                pointHoverRadius: 7,
                borderWidth: 2.5,
                tension: 0.4,
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => ` BMI: ${ctx.parsed.y}`,
                        afterLabel: ctx => {
                            const v = ctx.parsed.y;
                            if (v < 18)  return ' Kurus';
                            if (v <= 25) return ' Normal';
                            return ' Gemuk';
                        }
                    }
                }
            },
            scales: {
                y: {
                    min: yMin,
                    max: yMax,
                    grid: { color: '#f3f4f6' },
                    ticks: { color: '#9ca3af', font: { size: 11 } },
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#9ca3af', font: { size: 11 } },
                }
            }
        }
    });
</script>
@endif
@endpush
