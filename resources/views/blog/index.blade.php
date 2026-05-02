@extends('layouts.app')
@section('title', 'Artikel Kesehatan')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Artikel Kesehatan</h2>
        <p class="text-sm text-gray-400 mt-0.5">Informasi seputar gizi, kesehatan, dan gaya hidup aktif</p>
    </div>
    <span class="text-xs px-3 py-1.5 rounded-full bg-emerald-100 text-emerald-700 font-medium">
        {{ $blogs->total() }} artikel
    </span>
</div>

@if($blogs->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-100 p-16 text-center">
        <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
            </svg>
        </div>
        <p class="text-gray-500 font-medium">Belum ada artikel</p>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($blogs as $blog)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm flex flex-col overflow-hidden hover:shadow-md transition-shadow">

                {{-- Header warna --}}
                <div class="h-2 bg-emerald-500"></div>

                <div class="p-5 flex flex-col gap-3 flex-1">
                    {{-- Judul --}}
                    <h3 class="font-bold text-gray-800 leading-snug line-clamp-2">{{ $blog->title }}</h3>

                    {{-- Deskripsi --}}
                    <p class="text-sm text-gray-500 leading-relaxed line-clamp-4 flex-1">{{ $blog->short_desc }}</p>

                    {{-- Footer --}}
                    <div class="pt-3 border-t border-gray-50 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-xs shrink-0">
                                {{ strtoupper(substr($blog->author?->name ?? 'A', 0, 1)) }}
                            </div>
                            <span class="text-xs text-gray-400 truncate">{{ $blog->author?->name ?? 'Admin' }}</span>
                            <span class="text-gray-200">·</span>
                            <span class="text-xs text-gray-400 shrink-0">{{ $blog->created_at->format('d M Y') }}</span>
                        </div>
                        <a href="{{ $blog->url }}" target="_blank" rel="noopener noreferrer"
                            class="shrink-0 flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium transition-colors">
                            Baca
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($blogs->hasPages())
        <div class="flex items-center justify-between mt-6">
            <p class="text-xs text-gray-400">
                Menampilkan {{ $blogs->firstItem() }}–{{ $blogs->lastItem() }} dari {{ $blogs->total() }} artikel
            </p>
            <div class="flex items-center gap-1.5">
                @if($blogs->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg border border-gray-100 text-xs text-gray-300 cursor-not-allowed">Sebelumnya</span>
                @else
                    <a href="{{ $blogs->previousPageUrl() }}"
                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-gray-50 transition-colors">Sebelumnya</a>
                @endif

                @foreach($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
                    <a href="{{ $url }}"
                       class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-medium transition-colors
                              {{ $page === $blogs->currentPage() ? 'bg-emerald-600 text-white' : 'border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($blogs->hasMorePages())
                    <a href="{{ $blogs->nextPageUrl() }}"
                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-gray-50 transition-colors">Berikutnya</a>
                @else
                    <span class="px-3 py-1.5 rounded-lg border border-gray-100 text-xs text-gray-300 cursor-not-allowed">Berikutnya</span>
                @endif
            </div>
        </div>
    @endif
@endif

@endsection
