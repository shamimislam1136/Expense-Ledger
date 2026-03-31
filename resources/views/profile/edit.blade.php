@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<section class="mx-auto max-w-2xl rounded-[32px] border border-white/70 bg-white/90 p-5 shadow-[0_30px_80px_-45px_rgba(15,23,42,0.35)] sm:p-8">
    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500 sm:text-sm">Account Settings</p>
    <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950 sm:mt-3 sm:text-3xl">Edit Profile</h1>
    <p class="mt-2 text-sm text-slate-600 sm:mt-3">Update your name and email address.</p>

    <form action="{{ route('profile.update') }}" method="POST" class="mt-6 sm:mt-8">
        @csrf
        @method('PATCH')

        <div class="space-y-5">
            <div class="space-y-2">
                <label for="name" class="text-sm font-medium text-slate-700">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-400" required>
                @error('name')
                    <p class="text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="email" class="text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-400" required>
                @error('email')
                    <p class="text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3 sm:mt-8">
            <button type="submit" class="rounded-full bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                <i class="bi bi-check-circle mr-2"></i>Save Changes
            </button>
            <a href="{{ route('dashboard') }}" class="rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                <i class="bi bi-x-circle mr-2"></i>Cancel
            </a>
        </div>
    </form>

    <div class="mt-8 border-t border-slate-200 pt-6">
        <h2 class="text-lg font-bold text-slate-950">Change Password</h2>
        <p class="mt-1 text-sm text-slate-600">Update your password to keep your account secure.</p>
        <a href="{{ route('profile.password') }}" class="mt-3 inline-flex items-center rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
            <i class="bi bi-key mr-2"></i>Change Password
        </a>
    </div>
</section>
@endsection