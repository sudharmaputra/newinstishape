@extends('layouts.app')
@section('title', 'Manage Blog')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Manage Blog</h2>
        <p class="text-sm text-gray-400 mt-0.5">Artikel kesehatan dari sumber resmi pemerintah</p>
    </div>
    <a href="{{ route('admin.blog.create') }}"
       class="flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Artikel
    </a>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
        {{ session('success') }}
    </div>
@endif

{{-- List --}}
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50">
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Artikel</th>
                <th class="text-left px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider w-48">URL</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider w-36">Dibuat Oleh</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider w-32">Tanggal</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider w-28">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($blogs as $blog)
                <tr class="hover:bg-gray-50 transition-colors">

                    {{-- Artikel --}}
                    <td class="px-5 py-4">
                        <p class="font-semibold text-gray-800 mb-1">{{ $blog->title }}</p>
                        <p class="text-xs text-gray-400 leading-relaxed line-clamp-2">{{ $blog->short_desc }}</p>
                    </td>

                    {{-- URL --}}
                    <td class="px-4 py-4">
                        <a href="{{ $blog->url }}" target="_blank"
                           class="text-xs text-emerald-600 hover:underline flex items-center gap-1 truncate max-w-44">
                            <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            <span class="truncate">{{ parse_url($blog->url, PHP_URL_HOST) }}</span>
                        </a>
                    </td>

                    {{-- Dibuat Oleh --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs text-gray-600">{{ $blog->author->name }}</span>
                    </td>

                    {{-- Tanggal --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs text-gray-400">
                            {{ $blog->created_at->translatedFormat('d M Y') }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-4 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.blog.edit', $blog) }}"
                               class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-gray-50 transition-colors">
                                Edit
                            </a>
                            <form action="{{ route('admin.blog.destroy', $blog) }}" method="POST"
                                  onsubmit="return confirm('Hapus artikel ini?')">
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
                    <td colspan="5" class="px-5 py-12 text-center text-sm text-gray-400">
                        Belum ada artikel. <a href="{{ route('admin.blog.create') }}" class="text-emerald-600 hover:underline">Tambah sekarang</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
