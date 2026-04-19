@extends('layouts.app')
@section('title', $user ? 'Edit User' : 'Tambah User')

@section('content')

<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.user.index') }}"
       class="flex items-center justify-center w-9 h-9 rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">{{ $user ? 'Edit User' : 'Tambah User' }}</h2>
        <p class="text-sm text-gray-400 mt-0.5">{{ $user ? 'Perbarui data akun ' . $user->name : 'Buat akun baru' }}</p>
    </div>
</div>

<div class="max-w-2xl">
    <form action="{{ $user ? route('admin.user.update', $user) : route('admin.user.store') }}"
          method="POST" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 flex flex-col gap-5">
        @csrf
        @if($user) @method('PUT') @endif

        {{-- Nama & Email --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user?->name) }}"
                       placeholder="Nama lengkap"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100
                              @error('name') border-red-300 @enderror">
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $user?->email) }}"
                       placeholder="email@contoh.com"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100
                              @error('email') border-red-300 @enderror">
                @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Password --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Password {{ $user ? '(kosongkan jika tidak diubah)' : '' }}
                </label>
                <input type="password" name="password"
                       placeholder="{{ $user ? 'Password baru...' : 'Minimal 6 karakter' }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100
                              @error('password') border-red-300 @enderror">
                @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       placeholder="Ulangi password"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
            </div>
        </div>

        {{-- Role & Kelamin --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Role</label>
                <select name="role"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 bg-white
                               @error('role') border-red-300 @enderror">
                    <option value="pengguna" {{ old('role', $user?->role) === 'pengguna' ? 'selected' : '' }}>Pengguna</option>
                    <option value="admin"    {{ old('role', $user?->role) === 'admin'    ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Jenis Kelamin</label>
                <select name="jenis_kel"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 bg-white">
                    <option value="">— Pilih —</option>
                    <option value="L" {{ old('jenis_kel', $user?->jenis_kel) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kel', $user?->jenis_kel) === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
        </div>

        {{-- Tgl Lahir & No Telp --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir"
                       value="{{ old('tgl_lahir', $user?->tgl_lahir?->format('Y-m-d')) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">No. Telepon</label>
                <input type="text" name="no_telp" value="{{ old('no_telp', $user?->no_telp) }}"
                       placeholder="08xxxxxxxxxx"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
            </div>
        </div>

        {{-- Jabatan --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Jabatan</label>
            <input type="text" name="jabatan" value="{{ old('jabatan', $user?->jabatan) }}"
                   placeholder="Contoh: Pasien, Karyawan..."
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
        </div>

        {{-- Alamat --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Alamat</label>
            <textarea name="alamat" rows="3" placeholder="Alamat lengkap..."
                      class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 resize-none">{{ old('alamat', $user?->alamat) }}</textarea>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
            <button type="submit"
                class="px-6 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">
                {{ $user ? 'Simpan Perubahan' : 'Tambah User' }}
            </button>
            <a href="{{ route('admin.user.index') }}"
               class="px-6 py-2.5 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
