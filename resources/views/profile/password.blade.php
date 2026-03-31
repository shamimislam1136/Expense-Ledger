@extends('layouts.app')

@section('title', 'Change Password')

@section('content')
<section class="mx-auto max-w-2xl rounded-[32px] border border-white/70 bg-white/90 p-5 shadow-[0_30px_80px_-45px_rgba(15,23,42,0.35)] sm:p-8">
    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500 sm:text-sm">Security</p>
    <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950 sm:mt-3 sm:text-3xl">Change Password</h1>
    <p class="mt-2 text-sm text-slate-600 sm:mt-3">Make sure your account is using a strong password.</p>

    <form action="{{ route('profile.password.update') }}" method="POST" class="mt-6 sm:mt-8">
        @csrf
        @method('PATCH')

        <div class="space-y-5">
            <div class="space-y-2">
                <label for="current_password" class="text-sm font-medium text-slate-700">Current Password</label>
                <input type="password" name="current_password" id="current_password" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-400" required>
                @error('current_password')
                    <p class="text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="password" class="text-sm font-medium text-slate-700">New Password</label>
                <input type="password" name="password" id="password" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-400" required>
                @error('password')
                    <p class="text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="password_confirmation" class="text-sm font-medium text-slate-700">Confirm New Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-400" required>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3 sm:mt-8">
            <button type="submit" class="rounded-full bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                <i class="bi bi-check-circle mr-2"></i>Update Password
            </button>
            <a href="{{ route('profile.edit') }}" class="rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                <i class="bi bi-arrow-left mr-2"></i>Back to Profile
            </a>
        </div>
    </form>
</section>
@endsection