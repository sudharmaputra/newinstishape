@extends('layouts.app')
@section('title', 'Menu Makanan')

@section('content')

@php
    $sesiInfo = [
        'pagi'  => ['label' => 'Sarapan Pagi', 'emoji' => '🌅', 'pct' => 30, 'bg' => 'bg-amber-50',  'border' => 'border-amber-200',  'badge' => 'bg-amber-100 text-amber-700',   'dot' => 'bg-amber-400'],
        'siang' => ['label' => 'Makan Siang',  'emoji' => '☀️', 'pct' => 40, 'bg' => 'bg-blue-50',   'border' => 'border-blue-200',   'badge' => 'bg-blue-100 text-blue-700',     'dot' => 'bg-blue-400'],
        'malam' => ['label' => 'Makan Malam',  'emoji' => '🌙', 'pct' => 30, 'bg' => 'bg-indigo-50', 'border' => 'border-indigo-200', 'badge' => 'bg-indigo-100 text-indigo-700', 'dot' => 'bg-indigo-400'],
    ];
@endphp

{{-- Header --}}
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Menu Makanan</h2>
        <p class="text-sm text-gray-400 mt-0.5">Semua menu dikelompokkan per sesi makan</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.food-search') }}"
               class="flex items-center gap-2 px-3 py-2 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span class="hidden sm:inline">Tambah dari FatSecret</span>
                <span class="sm:hidden">Tambah</span>
            </a>
        @endif
        <a href="{{ route('rekomendasi') }}"
           class="flex items-center gap-2 px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span class="hidden sm:inline">Kembali ke Rekomendasi</span>
            <span class="sm:hidden">Rekomendasi</span>
        </a>
    </div>
</div>

{{-- Search bar --}}
<div class="relative mb-4">
    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
    </svg>
    <input type="text" id="searchInput" placeholder="Cari nama makanan..."
        oninput="applyFilters()"
        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
</div>

{{-- Filter tab --}}
<div class="flex flex-wrap items-center gap-2 mb-6">
    <button onclick="filterMakanan('semua')" id="tabSemua"
        class="tab-btn px-4 py-2 rounded-xl text-sm font-medium bg-emerald-600 text-white transition-colors">
        Semua Menu
    </button>
    <button onclick="filterMakanan('favorit')" id="tabFavorit"
        class="tab-btn px-4 py-2 rounded-xl text-sm font-medium bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors">
        ❤️ Favorit Saya
    </button>

    <div class="ml-auto flex items-center gap-1 p-1 bg-gray-100 rounded-xl">
        <button onclick="setSajian('per_100g')" id="btn100g"
            class="px-4 py-2 rounded-lg text-xs font-semibold transition-all bg-white text-emerald-700 shadow-sm">
            Per 100g
        </button>
        <button onclick="setSajian('per_serving')" id="btnServing"
            class="px-4 py-2 rounded-lg text-xs font-semibold transition-all text-gray-500 hover:text-gray-700">
            Per Serving
        </button>
    </div>
</div>

{{-- Grup per sesi --}}
@foreach($urutan as $sesi)
    @php $info = $sesiInfo[$sesi]; $items = $makanan->get($sesi, collect()); @endphp

    <div class="mb-8 sesi-group" data-sesi="{{ $sesi }}">
        <div class="flex items-center gap-3 mb-4">
            <span class="w-2.5 h-2.5 rounded-full {{ $info['dot'] }}"></span>
            <h3 class="font-semibold text-gray-800">{{ $info['emoji'] }} {{ $info['label'] }}</h3>
            <span class="text-xs px-2.5 py-1 rounded-full {{ $info['badge'] }}">{{ $items->count() }} menu</span>
        </div>

        @if($items->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 p-6 text-center text-sm text-gray-400">
                Belum ada menu untuk sesi ini
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 lg:gap-4">
                @foreach($items as $item)
                    <div class="makanan-card bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col
                                {{ $item->disukai_user ? 'is-favorit' : '' }}"
                         data-id="{{ $item->id }}"
                         data-nama="{{ strtolower($item->nama_makanan) }}"
                         data-sajian="{{ $item->sajian ?? '' }}">

                        {{-- Gambar / placeholder --}}
                        <div class="h-32 {{ $info['bg'] }} flex items-center justify-center">
                            @if($item->gambar_mk)
                                <img src="{{ asset('storage/' . $item->gambar_mk) }}"
                                     class="w-full h-full object-cover" alt="{{ $item->nama_makanan }}">
                            @else
                                <span class="text-4xl">
                                    {{ $sesi === 'pagi' ? '🍳' : ($sesi === 'siang' ? '🍱' : ($sesi === 'malam' ? '🍽️' : '🍌')) }}
                                </span>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="p-4 flex flex-col gap-2 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <p class="font-semibold text-gray-800 text-sm leading-tight flex-1">{{ $item->nama_makanan }}</p>
                                {{-- Tombol favorit --}}
                                <button onclick="toggleSuka({{ $item->id }}, this)"
                                    data-url="{{ route('makanan.suka', $item->id) }}"
                                    data-favorit="{{ $item->disukai_user ? '1' : '0' }}"
                                    class="flex-shrink-0 transition-all hover:scale-110">
                                    <svg class="w-4 h-4 transition-colors {{ $item->disukai_user ? 'text-red-500 fill-red-500' : 'text-gray-300 fill-none' }}"
                                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </button>
                            </div>
                            <p class="text-xs text-gray-400 leading-relaxed flex-1">{{ $item->deskripsi }}</p>

                            <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                                <span class="text-sm font-bold text-orange-500">{{ $item->kalori }} kal</span>
                                <span class="text-xs text-gray-400 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-red-400 fill-red-400" viewBox="0 0 24 24">
                                        <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                    <span class="jumlah-suka-{{ $item->id }}">{{ $item->jumlah_suka }}</span>
                                </span>
                            </div>

                            <div class="grid grid-cols-3 gap-1.5 text-center">
                                <div class="bg-blue-50 rounded-lg py-1.5">
                                    <p class="text-xs font-bold text-blue-600">{{ $item->karbohidrat }}g</p>
                                    <p class="text-xs text-gray-400">Karbo</p>
                                </div>
                                <div class="bg-emerald-50 rounded-lg py-1.5">
                                    <p class="text-xs font-bold text-emerald-600">{{ $item->protein }}g</p>
                                    <p class="text-xs text-gray-400">Protein</p>
                                </div>
                                <div class="bg-orange-50 rounded-lg py-1.5">
                                    <p class="text-xs font-bold text-orange-500">{{ $item->lemak }}g</p>
                                    <p class="text-xs text-gray-400">Lemak</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="show-more-wrap mt-4 text-center hidden">
                <button onclick="tampilkanSemua(this)"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-sm font-medium text-gray-700 transition-colors">
                    <span class="btn-label"></span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>
        @endif
    </div>
@endforeach

@endsection

@push('scripts')
<script>
const csrfToken  = '{{ csrf_token() }}';
const LIMIT      = 4;
let   activeFilter = 'semua';
let   modeSajian   = 'per_100g';

function setSajian(mode) {
    modeSajian = mode;
    document.getElementById('btn100g').className    = 'px-4 py-2 rounded-lg text-xs font-semibold transition-all ' +
        (mode === 'per_100g' ? 'bg-white text-emerald-700 shadow-sm' : 'text-gray-500 hover:text-gray-700');
    document.getElementById('btnServing').className = 'px-4 py-2 rounded-lg text-xs font-semibold transition-all ' +
        (mode === 'per_serving' ? 'bg-white text-emerald-700 shadow-sm' : 'text-gray-500 hover:text-gray-700');
    applyFilters();
}

// ── Init: sembunyikan kartu > LIMIT per sesi ──────────────────────────
document.addEventListener('DOMContentLoaded', () => applyFilters());

function applyFilters() {
    const q = document.getElementById('searchInput').value.trim().toLowerCase();

    document.querySelectorAll('.sesi-group').forEach(group => {
        const cards    = [...group.querySelectorAll('.makanan-card')];
        const wrap     = group.querySelector('.show-more-wrap');
        const btn      = wrap?.querySelector('button');
        let   visible  = 0;
        let   hidden   = 0;

        cards.forEach((card, i) => {
            const matchFilter = activeFilter === 'semua' || card.classList.contains('is-favorit');
            const matchSearch = !q || card.dataset.nama.includes(q);
            const sajian      = card.dataset.sajian ?? '';
            const matchSajian = modeSajian === 'per_100g'
                ? (!sajian || sajian === 'Per 100g')
                : (sajian && sajian !== 'Per 100g');
            // Saat search aktif, abaikan limit
            const withinLimit = q ? true : i < LIMIT;
            const show = matchFilter && matchSearch && matchSajian && withinLimit;

            card.style.display = show ? '' : 'none';
            if (show) visible++;
            // Hitung yang tersembunyi hanya karena limit (bukan filter/search)
            if (matchFilter && matchSearch && !withinLimit) hidden++;
        });

        // Tombol "lihat lebih"
        if (wrap) {
            if (hidden > 0 && !q) {
                wrap.querySelector('.btn-label').textContent = `Lihat ${hidden} menu lainnya`;
                wrap.classList.remove('hidden');
            } else {
                wrap.classList.add('hidden');
            }
        }

        // Sembunyikan seluruh sesi jika tidak ada kartu yang tampil
        group.style.display = visible > 0 ? '' : 'none';
    });
}

function tampilkanSemua(btn) {
    const group = btn.closest('.sesi-group');
    group.querySelectorAll('.makanan-card').forEach(card => {
        const matchFilter = activeFilter === 'semua' || card.classList.contains('is-favorit');
        const sajian      = card.dataset.sajian ?? '';
        const matchSajian = modeSajian === 'per_100g'
            ? (!sajian || sajian === 'Per 100g')
            : (sajian && sajian !== 'Per 100g');
        if (matchFilter && matchSajian) card.style.display = '';
    });
    btn.closest('.show-more-wrap').classList.add('hidden');
}

function filterMakanan(mode) {
    activeFilter = mode;
    document.getElementById('tabSemua').className   = 'tab-btn px-4 py-2 rounded-xl text-sm font-medium transition-colors ' +
        (mode === 'semua'   ? 'bg-emerald-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50');
    document.getElementById('tabFavorit').className = 'tab-btn px-4 py-2 rounded-xl text-sm font-medium transition-colors ' +
        (mode === 'favorit' ? 'bg-emerald-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50');
    applyFilters();
}

async function toggleSuka(id, btn) {
    const url = btn.dataset.url;
    try {
        const res  = await fetch(url, {
            method:  'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        });
        const data = await res.json();

        const svg = btn.querySelector('svg');
        if (data.disukai) {
            svg.classList.add('text-red-500', 'fill-red-500');
            svg.classList.remove('text-gray-300', 'fill-none');
            btn.dataset.favorit = '1';
            btn.closest('.makanan-card').classList.add('is-favorit');
        } else {
            svg.classList.remove('text-red-500', 'fill-red-500');
            svg.classList.add('text-gray-300', 'fill-none');
            btn.dataset.favorit = '0';
            btn.closest('.makanan-card').classList.remove('is-favorit');
        }

        document.querySelectorAll('.jumlah-suka-' + id).forEach(el => el.textContent = data.jumlah_suka);

        if (activeFilter === 'favorit') applyFilters();
    } catch (e) {
        console.error(e);
    }
}
</script>
@endpush
