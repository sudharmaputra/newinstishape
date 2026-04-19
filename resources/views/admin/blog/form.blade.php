@extends('layouts.app')
@section('title', $blog ? 'Edit Artikel' : 'Tambah Artikel')

@section('content')

{{-- Header --}}
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.blog.index') }}"
       class="flex items-center justify-center w-9 h-9 rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">{{ $blog ? 'Edit Artikel' : 'Tambah Artikel' }}</h2>
        <p class="text-sm text-gray-400 mt-0.5">{{ $blog ? 'Perbarui informasi artikel' : 'Tambah artikel kesehatan dari sumber resmi' }}</p>
    </div>
</div>

<div class="max-w-2xl">
    <form action="{{ $blog ? route('admin.blog.update', $blog) : route('admin.blog.store') }}"
          method="POST" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col gap-5">
        @csrf
        @if($blog) @method('PUT') @endif

        {{-- Title --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Artikel</label>
            <input type="text" name="title" value="{{ old('title', $blog?->title) }}"
                   placeholder="Contoh: Apa Itu Indeks Massa Tubuh (IMT)?"
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100
                          @error('title') border-red-300 @enderror">
            @error('title')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Short Desc --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Ringkasan</label>
            <textarea name="short_desc" rows="5"
                      placeholder="Tulis ringkasan singkat isi artikel (2-4 kalimat)..."
                      class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 resize-none
                             @error('short_desc') border-red-300 @enderror">{{ old('short_desc', $blog?->short_desc) }}</textarea>
            @error('short_desc')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- URL --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">URL Sumber</label>
            <input type="url" name="url" value="{{ old('url', $blog?->url) }}"
                   placeholder="https://p2ptm.kemkes.go.id/..."
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100
                          @error('url') border-red-300 @enderror">
            @error('url')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
            <p class="text-xs text-gray-400 mt-1">Gunakan URL dari situs resmi pemerintah (kemkes.go.id, p2ptm.kemkes.go.id, dll.)</p>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                class="px-6 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">
                {{ $blog ? 'Simpan Perubahan' : 'Tambah Artikel' }}
            </button>
            <a href="{{ route('admin.blog.index') }}"
               class="px-6 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
