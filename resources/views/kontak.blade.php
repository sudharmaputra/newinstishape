@extends('layouts.app')
@section('title', 'Hubungi Admin')

@section('content')

<div class="max-w-xl mx-auto">

    {{-- Header --}}
    <div class="text-center mb-8">
        <div class="w-16 h-16 rounded-2xl bg-emerald-100 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800">Hubungi Admin</h2>
        <p class="text-sm text-gray-400 mt-1">Butuh bantuan? Hubungi kami langsung melalui WhatsApp atau email</p>
    </div>

    {{-- Use case cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
        <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex gap-3">
            <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-blue-700">Koreksi Data</p>
                <p class="text-xs text-blue-500 mt-0.5">Data pengukuran atau profil tidak sesuai</p>
            </div>
        </div>
        <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4 flex gap-3">
            <div class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-amber-700">Ganti Password</p>
                <p class="text-xs text-amber-500 mt-0.5">Minta reset password akun Anda</p>
            </div>
        </div>
    </div>

    {{-- Kontak admin --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">

        {{-- Info admin --}}
        <div class="flex items-center gap-3 pb-4 border-b border-gray-50">
            <div class="w-11 h-11 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-lg shrink-0">
                {{ strtoupper(substr($admin?->name ?? 'A', 0, 1)) }}
            </div>
            <div>
                <p class="font-semibold text-gray-800">{{ $admin?->name ?? 'Admin' }}</p>
                <p class="text-xs text-gray-400">Administrator InistiShape</p>
            </div>
        </div>

        {{-- ID Pengguna user sendiri --}}
        <div class="bg-gray-50 rounded-xl px-4 py-3 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-400">ID Pengguna kamu</p>
                <p class="text-lg font-bold text-gray-800 font-mono tracking-widest mt-0.5">{{ auth()->user()->id_pengguna }}</p>
            </div>
            <button onclick="copyText('{{ auth()->user()->id_pengguna }}', this)"
                class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-500 hover:bg-gray-100 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                Salin
            </button>
        </div>
        <p class="text-xs text-gray-400 -mt-2">Sertakan ID ini saat menghubungi admin agar data kamu mudah ditemukan.</p>

        {{-- WhatsApp --}}
        @php
            $noTelp = preg_replace('/[^0-9]/', '', $admin?->no_telp ?? '');
            $waNumber = $noTelp ? '62' . ltrim($noTelp, '0') : null;
            $waMsg = urlencode('Halo Admin, saya pengguna InistiShape dengan ID ' . auth()->user()->id_pengguna . '. Saya ingin ');
        @endphp

        @if($waNumber)
            <a href="https://wa.me/{{ $waNumber }}?text={{ $waMsg }}"
               target="_blank" rel="noopener noreferrer"
               class="flex items-center justify-center gap-2.5 w-full py-3 rounded-xl bg-green-500 hover:bg-green-600 text-white font-semibold text-sm transition-colors">
                <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Hubungi via WhatsApp
            </a>
        @else
            <div class="flex items-center gap-2.5 w-full py-3 rounded-xl bg-gray-100 text-gray-400 font-medium text-sm justify-center cursor-not-allowed">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.948V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 7V6a2 2 0 012-2z"/>
                </svg>
                WhatsApp belum dikonfigurasi
            </div>
        @endif

        {{-- Email --}}
        @if($admin?->email)
            <div class="flex items-center gap-3">
                <div class="flex-1 bg-gray-50 rounded-xl px-4 py-2.5 text-sm text-gray-700 font-mono truncate">
                    {{ $admin->email }}
                </div>
                <button onclick="copyText('{{ $admin->email }}', this)"
                    class="shrink-0 flex items-center gap-1.5 px-3 py-2.5 rounded-xl border border-gray-200 text-xs text-gray-500 hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                    Salin email
                </button>
            </div>
        @endif

    </div>

</div>

@endsection

@push('scripts')
<script>
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<svg class="w-3.5 h-3.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Tersalin!';
        setTimeout(() => btn.innerHTML = orig, 2000);
    });
}
</script>
@endpush
