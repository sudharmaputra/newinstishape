@extends('layouts.app')
@section('title', 'Cari Makanan')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Cari Makanan</h2>
        <p class="text-sm text-gray-400 mt-0.5">Tambahkan makanan dari FatSecret ke daftar menu</p>
    </div>
    <span class="text-xs px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700 font-medium">
        {{ number_format($total) }} hasil ditemukan
    </span>
</div>

{{-- Search bar --}}
<form method="GET" action="{{ route('admin.food-search') }}" class="mb-6">
    <div class="flex gap-3">
        <div class="relative flex-1">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
            </svg>
            <input type="text" name="q" value="{{ $query }}"
                placeholder="Cari makanan... (contoh: nasi goreng, ayam, salad)"
                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
        </div>
        <button type="submit"
            class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">
            Cari
        </button>
    </div>
</form>

{{-- Grid makanan --}}
@if($foods->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">
        <p class="text-gray-400 text-sm">Tidak ada hasil untuk <strong>{{ $query }}</strong></p>
    </div>
@else
    <div class="grid grid-cols-4 gap-4 mb-6">
        @foreach($foods as $food)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col overflow-hidden">

                {{-- Placeholder gambar --}}
                <div class="h-28 bg-gray-50 flex items-center justify-center">
                    <span class="text-4xl">🍽️</span>
                </div>

                {{-- Info --}}
                <div class="p-4 flex flex-col gap-2 flex-1">
                    <p class="font-semibold text-gray-800 text-sm leading-tight line-clamp-2">{{ $food['nama_makanan'] }}</p>

                    {{-- Kalori + badge per 100g --}}
                    <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                        <span class="text-sm font-bold text-orange-500">{{ $food['kalori'] }} kal</span>
                        <span class="text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full">per 100g</span>
                    </div>

                    {{-- Klasifikasi Makro --}}
                    <div class="grid grid-cols-3 gap-1 text-center">
                        <div class="{{ $food['kelas_karbo']['class'] }} rounded-lg py-1.5">
                            <p class="text-xs font-bold">{{ $food['kelas_karbo']['label'] }}</p>
                            <p class="text-xs opacity-70">Karbo</p>
                        </div>
                        <div class="{{ $food['kelas_protein']['class'] }} rounded-lg py-1.5">
                            <p class="text-xs font-bold">{{ $food['kelas_protein']['label'] }}</p>
                            <p class="text-xs opacity-70">Protein</p>
                        </div>
                        <div class="{{ $food['kelas_lemak']['class'] }} rounded-lg py-1.5">
                            <p class="text-xs font-bold">{{ $food['kelas_lemak']['label'] }}</p>
                            <p class="text-xs opacity-70">Lemak</p>
                        </div>
                    </div>

                    {{-- Tombol tambah --}}
                    <button
                        onclick="bukaModal({{ json_encode($food) }})"
                        class="mt-1 w-full py-2 rounded-xl bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700 transition-colors flex items-center justify-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah ke Menu
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-400">
            Halaman {{ $currentPage + 1 }} dari {{ $totalPages }}
        </p>
        <div class="flex items-center gap-2">
            @if($currentPage > 0)
                <a href="{{ route('admin.food-search', ['q' => $query, 'page' => $currentPage - 1]) }}"
                   class="flex items-center gap-1.5 px-4 py-2 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Sebelumnya
                </a>
            @endif

            {{-- Nomor halaman (max 5 ditampilkan) --}}
            @php
                $start = max(0, $currentPage - 2);
                $end   = min($totalPages - 1, $start + 4);
                $start = max(0, $end - 4);
            @endphp
            @for($i = $start; $i <= $end; $i++)
                <a href="{{ route('admin.food-search', ['q' => $query, 'page' => $i]) }}"
                   class="w-9 h-9 flex items-center justify-center rounded-xl text-sm font-medium transition-colors
                          {{ $i === $currentPage ? 'bg-emerald-600 text-white' : 'border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                    {{ $i + 1 }}
                </a>
            @endfor

            @if($currentPage < $totalPages - 1)
                <a href="{{ route('admin.food-search', ['q' => $query, 'page' => $currentPage + 1]) }}"
                   class="flex items-center gap-1.5 px-4 py-2 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                    Berikutnya
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>
@endif

{{-- Modal pilih waktu makan --}}
<div id="modal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm" onclick="tutupModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 p-6">

        <div class="flex items-center justify-between mb-5">
            <h3 class="font-bold text-gray-800">Tambah ke Menu</h3>
            <button onclick="tutupModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Info makanan --}}
        <div class="bg-gray-50 rounded-xl p-4 mb-5">
            <p id="modal-nama" class="font-semibold text-gray-800 text-sm mb-2"></p>

            {{-- Loading state --}}
            <div id="modal-loading" class="flex items-center gap-2 text-xs text-gray-400">
                <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                </svg>
                Memuat data nutrisi per 100g...
            </div>

            {{-- Detail setelah load --}}
            <div id="modal-detail" class="hidden">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-sm font-bold text-orange-500" id="modal-kalori"></span>
                    <span class="text-xs text-gray-500 bg-white px-2 py-0.5 rounded-full border border-gray-200">per 100g</span>
                </div>
                {{-- Grid klasifikasi + nilai numerik --}}
                <div class="grid grid-cols-3 gap-1.5 text-center" id="modal-kelas"></div>
            </div>
        </div>

        {{-- Pilih waktu makan --}}
        <p class="text-sm font-medium text-gray-700 mb-3">Jadikan menu untuk sesi:</p>
        <div class="grid grid-cols-2 gap-2 mb-5">
            @foreach(['pagi' => ['🌅','Sarapan Pagi'], 'siang' => ['☀️','Makan Siang'], 'malam' => ['🌙','Makan Malam']] as $val => $opt)
                <button type="button"
                    onclick="pilihSesi('{{ $val }}', this)"
                    data-sesi="{{ $val }}"
                    class="sesi-btn flex items-center gap-2 p-3 rounded-xl border-2 border-gray-100 text-left text-sm font-medium text-gray-600 hover:border-emerald-400 hover:bg-emerald-50 transition-all">
                    <span class="text-lg">{{ $opt[0] }}</span>
                    <span>{{ $opt[1] }}</span>
                </button>
            @endforeach
        </div>

        <button onclick="simpanMakanan()"
            class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors disabled:opacity-50"
            id="btn-simpan" disabled>
            Simpan ke Menu
        </button>

        <p id="modal-feedback" class="text-center text-xs mt-3 hidden"></p>
    </div>
</div>

@endsection

@push('scripts')
<script>
const csrfToken = '{{ csrf_token() }}';
const storeUrl  = '{{ route('admin.food-search.store') }}';
const detailUrl = '{{ route('admin.food-search.detail') }}';

let selectedFood = null;
let selectedSesi = null;

function kelasHtml(kelas, label, nilai) {
    return `<div class="${kelas.class} rounded-lg py-2">
        <p class="text-xs font-bold">${kelas.label}</p>
        <p class="text-xs font-medium opacity-80">${nilai}g</p>
        <p class="text-xs opacity-60">${label}</p>
    </div>`;
}

function bukaModal(food) {
    selectedFood = food;
    selectedSesi = null;

    // Tampilkan data langsung dari kartu (konsisten dengan yang dilihat user)
    document.getElementById('modal-nama').textContent = food.nama_makanan;
    document.getElementById('modal-kalori').textContent = food.kalori + ' kal';
    document.getElementById('modal-kelas').innerHTML =
        kelasHtml(food.kelas_karbo,   'Karbo',   food.karbohidrat) +
        kelasHtml(food.kelas_protein, 'Protein', food.protein)     +
        kelasHtml(food.kelas_lemak,   'Lemak',   food.lemak);

    document.getElementById('modal-loading').classList.add('hidden');
    document.getElementById('modal-detail').classList.remove('hidden');
    document.getElementById('btn-simpan').disabled = true;
    document.getElementById('modal-feedback').classList.add('hidden');

    document.querySelectorAll('.sesi-btn').forEach(b => {
        b.classList.remove('border-emerald-400', 'bg-emerald-50', 'text-emerald-700');
        b.classList.add('border-gray-100', 'text-gray-600');
    });

    document.getElementById('modal').classList.remove('hidden');
}

function tutupModal() {
    document.getElementById('modal').classList.add('hidden');
}

function pilihSesi(sesi, btn) {
    selectedSesi = sesi;
    document.querySelectorAll('.sesi-btn').forEach(b => {
        b.classList.remove('border-emerald-400', 'bg-emerald-50', 'text-emerald-700');
        b.classList.add('border-gray-100', 'text-gray-600');
    });
    btn.classList.add('border-emerald-400', 'bg-emerald-50', 'text-emerald-700');
    btn.classList.remove('border-gray-100', 'text-gray-600');
    document.getElementById('btn-simpan').disabled = false;
}

async function simpanMakanan() {
    if (!selectedFood || !selectedSesi) return;

    const btn = document.getElementById('btn-simpan');
    const fb  = document.getElementById('modal-feedback');
    btn.disabled    = true;
    btn.textContent = 'Menyimpan...';

    try {
        const res  = await fetch(storeUrl, {
            method:  'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept':       'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                nama_makanan: selectedFood.nama_makanan,
                kalori:       selectedFood.kalori,
                lemak:        selectedFood.kelas_lemak.label,
                protein:      selectedFood.kelas_protein.label,
                karbohidrat:  selectedFood.kelas_karbo.label,
                lemak_val:    selectedFood.lemak,
                protein_val:  selectedFood.protein,
                karbo_val:    selectedFood.karbohidrat,
                waktu_makan:  selectedSesi,
            }),
        });
        const data = await res.json();

        fb.textContent = data.message ?? 'Berhasil ditambahkan!';
        fb.className   = 'text-center text-xs mt-3 text-emerald-600';
        btn.textContent = 'Tersimpan ✓';

        setTimeout(tutupModal, 1500);
    } catch (e) {
        fb.textContent = 'Gagal menyimpan. Coba lagi.';
        fb.className   = 'text-center text-xs mt-3 text-red-500';
        btn.disabled    = false;
        btn.textContent = 'Simpan ke Menu';
    }
}
</script>
@endpush
