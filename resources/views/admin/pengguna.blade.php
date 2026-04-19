@extends('layouts.app')
@section('title', 'Daftar Pengguna')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Daftar Pengguna</h2>
        <p class="text-sm text-gray-400 mt-0.5">Ringkasan data kesehatan seluruh pengguna</p>
    </div>
    <div class="flex items-center gap-3">
        <span class="text-xs px-3 py-1.5 rounded-full bg-blue-100 text-blue-700 font-medium">
            {{ $pengguna->count() }} pengguna terdaftar
        </span>
        <a href="{{ route('admin.report.all') }}" target="_blank"
           class="flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Generate Report Semua
        </a>
    </div>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50">
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengguna</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Umur</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Berat</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">BMI</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tensi</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Suka Makanan</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Ukur Terakhir</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Laporan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($pengguna as $p)
                @php
                    $bmi = $p['bmi'];
                    if (!$bmi) {
                        $bmiLabel = null; $bmiColor = null;
                    } elseif ($bmi < 18.5) {
                        $bmiLabel = 'Kurus'; $bmiColor = 'bg-blue-100 text-blue-700';
                    } elseif ($bmi < 25) {
                        $bmiLabel = 'Normal'; $bmiColor = 'bg-emerald-100 text-emerald-700';
                    } elseif ($bmi < 30) {
                        $bmiLabel = 'Gemuk'; $bmiColor = 'bg-amber-100 text-amber-700';
                    } else {
                        $bmiLabel = 'Obesitas'; $bmiColor = 'bg-red-100 text-red-700';
                    }

                    // Klasifikasi tensi
                    $tensiLabel = null; $tensiColor = null;
                    if ($p['tensi_kon'] && $p['tensi_rel']) {
                        if ($p['tensi_kon'] < 120 && $p['tensi_rel'] < 80) {
                            $tensiLabel = 'Normal'; $tensiColor = 'text-emerald-600';
                        } elseif ($p['tensi_kon'] < 130 && $p['tensi_rel'] < 80) {
                            $tensiLabel = 'Tinggi'; $tensiColor = 'text-amber-500';
                        } else {
                            $tensiLabel = null; $tensiColor = null;
                        }
                    }
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">

                    {{-- Pengguna --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-sm flex-shrink-0">
                                {{ strtoupper(substr($p['name'], 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $p['name'] }}</p>
                                <p class="text-xs text-gray-400">{{ $p['email'] }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Umur --}}
                    <td class="px-4 py-4 text-center">
                        @if($p['usia'])
                            <span class="font-medium text-gray-700">{{ $p['usia'] }}</span>
                            <span class="text-gray-400 text-xs"> thn</span>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>

                    {{-- Berat --}}
                    <td class="px-4 py-4 text-center">
                        @if($p['berat'])
                            <span class="font-medium text-gray-700">{{ $p['berat'] }}</span>
                            <span class="text-gray-400 text-xs"> kg</span>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>

                    {{-- BMI --}}
                    <td class="px-4 py-4 text-center">
                        @if($bmi)
                            <div class="flex flex-col items-center gap-1">
                                <span class="font-bold text-gray-800">{{ number_format($bmi, 1) }}</span>
                                <span class="text-xs px-2 py-0.5 rounded-full {{ $bmiColor }}">{{ $bmiLabel }}</span>
                            </div>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>

                    {{-- Tensi --}}
                    <td class="px-4 py-4 text-center">
                        @if($p['tensi_kon'] && $p['tensi_rel'])
                            <div class="flex flex-col items-center gap-0.5">
                                <span class="font-medium text-gray-700">{{ $p['tensi_kon'] }}/{{ $p['tensi_rel'] }}</span>
                                <span class="text-xs {{ $tensiColor }}">{{ $tensiLabel }}</span>
                            </div>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>

                    {{-- Suka Makanan --}}
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-red-400 fill-red-400" viewBox="0 0 24 24">
                                <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            <span class="font-semibold text-gray-700">{{ $p['jumlah_suka'] }}</span>
                            <span class="text-xs text-gray-400">menu</span>
                        </div>
                    </td>

                    {{-- Ukur Terakhir --}}
                    <td class="px-4 py-4 text-center">
                        @if($p['tgl_ukur'])
                            <span class="text-xs text-gray-400">
                                {{ \Carbon\Carbon::parse($p['tgl_ukur'])->translatedFormat('d M Y') }}
                            </span>
                        @else
                            <span class="text-xs text-gray-300">Belum ada data</span>
                        @endif
                    </td>

                    {{-- Laporan --}}
                    <td class="px-4 py-4 text-center">
                        <a href="{{ route('admin.report.user', $p['id']) }}" target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 text-xs font-medium hover:bg-indigo-100 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            Print
                        </a>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-sm text-gray-400">
                        Belum ada pengguna terdaftar
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
