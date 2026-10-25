@extends('layouts.app')

@section('title', 'Profil Saya')
@section('subtitle', 'Kelola informasi akun dan kata sandi Anda')

@section('content')
    <div class="grid max-w-4xl grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Informasi Akun --}}
        <form action="{{ route('profile.update') }}" method="POST"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-600">
                    <x-icon name="user" class="h-5 w-5" />
                </span>
                <div>
                    <h3 class="text-base font-semibold text-slate-800">Informasi Akun</h3>
                    <p class="text-xs text-slate-400">Perbarui nama dan alamat email</p>
                </div>
            </div>

            @if ($errors->has('name') || $errors->has('email'))
                @include('partials.errors')
            @endif

            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Nama <span class="text-red-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <p class="mt-1 text-xs text-slate-400">Email ini dipakai untuk masuk ke aplikasi.</p>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button type="submit" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Simpan</button>
            </div>
        </form>

        {{-- Ubah Password --}}
        <form action="{{ route('profile.password') }}" method="POST"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-icon name="lock" class="h-5 w-5" />
                </span>
                <div>
                    <h3 class="text-base font-semibold text-slate-800">Ubah Password</h3>
                    <p class="text-xs text-slate-400">Gunakan password yang kuat dan mudah diingat</p>
                </div>
            </div>

            @if ($errors->hasAny(['current_password', 'password']))
                @include('partials.errors')
            @endif

            <div>
                <label for="current_password" class="mb-1 block text-sm font-medium text-slate-700">Password Saat Ini <span class="text-red-500">*</span></label>
                <input type="password" name="current_password" id="current_password" required autocomplete="current-password"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password Baru <span class="text-red-500">*</span></label>
                <input type="password" name="password" id="password" required autocomplete="new-password"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                <p class="mt-1 text-xs text-slate-400">Minimal 8 karakter.</p>
            </div>

            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700">Konfirmasi Password Baru <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>

            <div class="flex items-center gap-3 pt-1">
                <button type="submit" class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-medium text-white hover:bg-amber-700">Ubah Password</button>
            </div>
        </form>
    </div>
@endsection
