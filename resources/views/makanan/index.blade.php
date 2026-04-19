@extends('layouts.app')
@section('title', 'Menu Makanan')

@section('content')

@php
    $sesiInfo = [
        'pagi'  => ['label' => 'Sarapan Pagi',  'emoji' => '🌅', 'pct' => 25, 'bg' => 'bg-amber-50',   'border' => 'border-amber-200',  'badge' => 'bg-amber-100 text-amber-700',    'dot' => 'bg-amber-400'],
        'siang' => ['label' => 'Makan Siang',    'emoji' => '☀️', 'pct' => 35, 'bg' => 'bg-blue-50',    'border' => 'border-blue-200',   'badge' => 'bg-blue-100 text-blue-700',      'dot' => 'bg-blue-400'],
        'malam' => ['label' => 'Makan Malam',    'emoji' => '🌙', 'pct' => 30, 'bg' => 'bg-indigo-50',  'border' => 'border-indigo-200', 'badge' => 'bg-indigo-100 text-indigo-700',  'dot' => 'bg-indigo-400'],
        'snack' => ['label' => 'Camilan',         'emoji' => '🍎', 'pct' => 10, 'bg' => 'bg-emerald-50', 'border' => 'border-emerald-200','badge' => 'bg-emerald-100 text-emerald-700','dot' => 'bg-emerald-400'],
    ];
@endphp

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Menu Makanan</h2>
        <p class="text-sm text-gray-400 mt-0.5">Semua menu dikelompokkan per sesi makan</p>
    </div>
    <div class="flex items-center gap-2">
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.food-search') }}"
               class="flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah dari FatSecret
            </a>
        @endif
        <a href="{{ route('rekomendasi') }}"
           class="flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Rekomendasi
        </a>
    </div>
</div>

{{-- Filter tab favorite --}}
<div class="flex items-center gap-2 mb-6">
    <button onclick="filterMakanan('semua')" id="tabSemua"
        class="tab-btn px-4 py-2 rounded-xl text-sm font-medium bg-emerald-600 text-white transition-colors">
        Semua Menu
    </button>
    <button onclick="filterMakanan('favorit')" id="tabFavorit"
        class="tab-btn px-4 py-2 rounded-xl text-sm font-medium bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors">
        ❤️ Favorit Saya
    </button>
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
            <div class="grid grid-cols-4 gap-4">
                @foreach($items as $item)
                    <div class="makanan-card bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col
                                {{ $item->disukai_user ? 'is-favorit' : '' }}"
                         data-id="{{ $item->id }}">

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
        @endif
    </div>
@endforeach

@endsection

@push('scripts')
<script>
const csrfToken = '{{ csrf_token() }}';

async function toggleSuka(id, btn) {
    const url      = btn.dataset.url;
    const isFavorit = btn.dataset.favorit === '1';

    try {
        const res  = await fetch(url, {
            method:  'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        });
        const data = await res.json();

        // Update ikon hati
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

        // Update jumlah suka
        document.querySelectorAll('.jumlah-suka-' + id).forEach(el => {
            el.textContent = data.jumlah_suka;
        });

        // Refresh filter jika sedang di tab favorit
        const activeTab = document.querySelector('.tab-btn.bg-emerald-600');
        if (activeTab?.id === 'tabFavorit') filterMakanan('favorit');

    } catch (e) {
        console.error(e);
    }
}

function filterMakanan(mode) {
    // Update tab style
    document.getElementById('tabSemua').className   = 'tab-btn px-4 py-2 rounded-xl text-sm font-medium transition-colors ' +
        (mode === 'semua' ? 'bg-emerald-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50');
    document.getElementById('tabFavorit').className = 'tab-btn px-4 py-2 rounded-xl text-sm font-medium transition-colors ' +
        (mode === 'favorit' ? 'bg-emerald-600 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50');

    document.querySelectorAll('.makanan-card').forEach(card => {
        const show = mode === 'semua' || card.classList.contains('is-favorit');
        card.style.display = show ? '' : 'none';
    });

    // Sembunyikan sesi yang semua itemnya hidden
    document.querySelectorAll('.sesi-group').forEach(group => {
        const visible = [...group.querySelectorAll('.makanan-card')].some(c => c.style.display !== 'none');
        group.style.display = visible ? '' : 'none';
    });
}
</script>
@endpush
