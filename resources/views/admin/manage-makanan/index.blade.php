@extends('layouts.app')
@section('title', 'Manage Makanan')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Manage Makanan</h2>
        <p class="text-sm text-gray-400 mt-0.5">Kelola seluruh data makanan dalam sistem</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.manage-makanan.report') }}" target="_blank"
           class="flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Report PDF
        </a>
        <a href="{{ route('admin.food-search') }}"
           class="flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Makanan
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
        {{ session('success') }}
    </div>
@endif

@php
    $sesiInfo = [
        'pagi'  => ['label' => 'Sarapan Pagi', 'badge' => 'bg-amber-100 text-amber-700'],
        'siang' => ['label' => 'Makan Siang',  'badge' => 'bg-blue-100 text-blue-700'],
        'malam' => ['label' => 'Makan Malam',  'badge' => 'bg-indigo-100 text-indigo-700'],
    ];
    $levelBadge = [
        'Rendah' => 'bg-emerald-100 text-emerald-700',
        'Sedang' => 'bg-amber-100 text-amber-700',
        'Tinggi' => 'bg-red-100 text-red-700',
    ];
@endphp

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100">
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Makanan</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sajian</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Sesi</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kalori</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Protein</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Karbo</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Lemak</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5 text-red-400 fill-red-400 inline" viewBox="0 0 24 24">
                        <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    Favorit
                </th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($makanan as $item)
                @php $sesi = $sesiInfo[$item->waktu_makan] ?? ['label' => $item->waktu_makan, 'badge' => 'bg-gray-100 text-gray-600']; @endphp
                <tr class="hover:bg-gray-50 transition-colors">

                    {{-- Makanan --}}
                    <td class="px-5 py-4">
                        <p class="font-semibold text-gray-800">{{ $item->nama_makanan }}</p>
                        <p class="text-xs text-gray-400 mt-0.5 line-clamp-1 max-w-xs">{{ $item->deskripsi }}</p>
                    </td>

                    {{-- Sajian --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs text-gray-600 bg-gray-100 px-2.5 py-1 rounded-full">
                            {{ $item->sajian ?? '—' }}
                        </span>
                    </td>

                    {{-- Sesi --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $sesi['badge'] }}">
                            {{ $sesi['label'] }}
                        </span>
                    </td>

                    {{-- Kalori --}}
                    <td class="px-4 py-4 text-center">
                        <span class="font-semibold text-orange-500">{{ $item->kalori }}</span>
                        <span class="text-xs text-gray-400"> kal</span>
                    </td>

                    {{-- Protein --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $levelBadge[$item->protein] ?? 'bg-gray-100 text-gray-500' }}">
                            {{ $item->protein }}
                        </span>
                    </td>

                    {{-- Karbo --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $levelBadge[$item->karbohidrat] ?? 'bg-gray-100 text-gray-500' }}">
                            {{ $item->karbohidrat }}
                        </span>
                    </td>

                    {{-- Lemak --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $levelBadge[$item->lemak] ?? 'bg-gray-100 text-gray-500' }}">
                            {{ $item->lemak }}
                        </span>
                    </td>

                    {{-- Favorit --}}
                    <td class="px-4 py-4 text-center">
                        <span class="font-semibold text-gray-700">{{ $item->disukai_count }}</span>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            <button type="button"
                                onclick="openEditModal({{ $item->id }}, '{{ addslashes($item->nama_makanan) }}')"
                                class="px-3 py-1.5 rounded-lg border border-blue-100 text-xs text-blue-500 hover:bg-blue-50 transition-colors">
                                Edit
                            </button>
                            <form action="{{ route('admin.manage-makanan.destroy', $item) }}" method="POST"
                                  onsubmit="return confirm('Hapus {{ addslashes($item->nama_makanan) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1.5 rounded-lg border border-red-100 text-xs text-red-500 hover:bg-red-50 transition-colors">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="9" class="px-5 py-12 text-center text-sm text-gray-400">
                        Belum ada data makanan.
                        <a href="{{ route('admin.food-search') }}" class="text-emerald-600 hover:underline">Tambah dari FatSecret</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($makanan->hasPages())
        <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100">
            <p class="text-xs text-gray-400">
                Menampilkan {{ $makanan->firstItem() }}–{{ $makanan->lastItem() }} dari {{ $makanan->total() }} makanan
            </p>
            <div class="flex items-center gap-1.5">
                @if($makanan->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg border border-gray-100 text-xs text-gray-300 cursor-not-allowed">Sebelumnya</span>
                @else
                    <a href="{{ $makanan->previousPageUrl() }}"
                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-gray-50 transition-colors">Sebelumnya</a>
                @endif

                @foreach($makanan->getUrlRange(1, $makanan->lastPage()) as $page => $url)
                    <a href="{{ $url }}"
                       class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-medium transition-colors
                              {{ $page === $makanan->currentPage() ? 'bg-emerald-600 text-white' : 'border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($makanan->hasMorePages())
                    <a href="{{ $makanan->nextPageUrl() }}"
                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-gray-50 transition-colors">Berikutnya</a>
                @else
                    <span class="px-3 py-1.5 rounded-lg border border-gray-100 text-xs text-gray-300 cursor-not-allowed">Berikutnya</span>
                @endif
            </div>
        </div>
    @endif
</div>

{{-- Modal Edit Nama Makanan --}}
<div id="editModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/40 px-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <h3 class="font-semibold text-gray-800 mb-1">Edit Nama Makanan</h3>
        <p class="text-xs text-gray-400 mb-4">Ubah nama makanan, data lain tidak akan berubah.</p>
        <form id="editForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="mb-4">
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Nama Makanan</label>
                <input type="text" name="nama_makanan" id="editNama"
                    class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-400"
                    required maxlength="255">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()"
                    class="px-4 py-2 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, nama) {
    document.getElementById('editForm').action = '/admin/manage-makanan/' + id;
    document.getElementById('editNama').value = nama;
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editNama').focus();
}
function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});
</script>

@endsection
