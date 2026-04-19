@extends('layouts.app')
@section('title', 'Manage User')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Manage User</h2>
        <p class="text-sm text-gray-400 mt-0.5">Kelola seluruh akun pengguna sistem</p>
    </div>
    <a href="{{ route('admin.user.create') }}"
       class="flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah User
    </a>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100">
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Role</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kelamin</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tgl Lahir</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengukuran</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Bergabung</th>
                <th class="text-center px-4 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition-colors">

                    {{-- User --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-sm flex-shrink-0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Role --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs px-2.5 py-1 rounded-full font-medium
                            {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    {{-- Kelamin --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-sm text-gray-600">
                            {{ $user->jenis_kel === 'L' ? 'Laki-laki' : ($user->jenis_kel === 'P' ? 'Perempuan' : '—') }}
                        </span>
                    </td>

                    {{-- Tgl Lahir --}}
                    <td class="px-4 py-4 text-center">
                        @if($user->tgl_lahir)
                            <p class="text-xs text-gray-700">{{ $user->tgl_lahir->format('d M Y') }}</p>
                            <p class="text-xs text-gray-400">{{ $user->usia }} tahun</p>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>

                    {{-- Pengukuran --}}
                    <td class="px-4 py-4 text-center">
                        <span class="font-semibold text-gray-700">{{ $user->ukur_count }}</span>
                        <span class="text-xs text-gray-400"> data</span>
                    </td>

                    {{-- Bergabung --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs text-gray-400">{{ $user->created_at->format('d M Y') }}</span>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-4 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.user.edit', $user) }}"
                               class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-gray-50 transition-colors">
                                Edit
                            </a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.user.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1.5 rounded-lg border border-red-100 text-xs text-red-500 hover:bg-red-50 transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <span class="px-3 py-1.5 text-xs text-gray-300">Anda</span>
                            @endif
                        </div>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-sm text-gray-400">Belum ada user terdaftar</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if($users->hasPages())
        <div class="flex items-center justify-between px-5 py-4 border-t border-gray-100">
            <p class="text-xs text-gray-400">
                Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} user
            </p>
            <div class="flex items-center gap-1.5">
                @if($users->onFirstPage())
                    <span class="px-3 py-1.5 rounded-lg border border-gray-100 text-xs text-gray-300 cursor-not-allowed">Sebelumnya</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}"
                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-gray-50 transition-colors">Sebelumnya</a>
                @endif

                @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    <a href="{{ $url }}"
                       class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-medium transition-colors
                              {{ $page === $users->currentPage() ? 'bg-emerald-600 text-white' : 'border border-gray-200 text-gray-600 hover:bg-gray-50' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}"
                       class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs text-gray-600 hover:bg-gray-50 transition-colors">Berikutnya</a>
                @else
                    <span class="px-3 py-1.5 rounded-lg border border-gray-100 text-xs text-gray-300 cursor-not-allowed">Berikutnya</span>
                @endif
            </div>
        </div>
    @endif
</div>

@endsection
