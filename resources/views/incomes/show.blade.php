@extends('layouts.app')

@section('title', 'Income Details')

@section('content')
<section class="mx-auto max-w-3xl rounded-[32px] border border-white/70 bg-white/90 p-5 shadow-[0_30px_80px_-45px_rgba(15,23,42,0.35)] sm:p-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500 sm:text-sm">Income details</p>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950 break-words sm:mt-3 sm:text-3xl">{{ $income->description }}</h1>
        </div>
        <a href="{{ route('incomes.edit', $income) }}" class="shrink-0 rounded-full border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50 sm:px-5 sm:py-3"><i class="bi bi-pencil mr-2"></i>Edit income</a>
    </div>

    <div class="mt-6 grid gap-4 sm:mt-8 sm:grid-cols-2">
        <div class="rounded-[28px] border border-emerald-100 bg-emerald-50/80 p-4 sm:p-5">
            <p class="text-sm font-semibold text-emerald-600">Original amount</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-950 sm:mt-3 sm:text-3xl">{{ \App\Support\CurrencyManager::format((float) $income->amount, $income->currency) }}</p>
        </div>
        <div class="rounded-[28px] border border-slate-100 bg-slate-50 p-4 sm:p-5">
            <p class="text-sm font-semibold text-slate-500">Converted amount</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-950 sm:mt-3 sm:text-3xl">{{ \App\Support\CurrencyManager::format($income->convertedAmount($selectedCurrency), $selectedCurrency) }}</p>
        </div>
    </div>

    <dl class="mt-6 grid gap-4 sm:mt-8 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-100 bg-white p-4 sm:p-5">
            <dt class="text-sm font-semibold text-slate-500">Date</dt>
            <dd class="mt-2 text-base font-semibold text-slate-900">{{ $income->date->format('M d, Y') }}</dd>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-4 sm:p-5">
            <dt class="text-sm font-semibold text-slate-500">Category</dt>
            <dd class="mt-2 text-base font-semibold text-slate-900">{{ $income->display_category }}</dd>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-4 sm:p-5">
            <dt class="text-sm font-semibold text-slate-500">Entry currency</dt>
            <dd class="mt-2 text-base font-semibold text-slate-900">{{ $income->currency }}</dd>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-4 sm:p-5">
            <dt class="text-sm font-semibold text-slate-500">Stored rate to USD</dt>
            <dd class="mt-2 text-base font-semibold text-slate-900">{{ number_format((float) $income->exchange_rate, 4) }}</dd>
        </div>
    </dl>

    <div class="mt-6 sm:mt-8">
        <a href="{{ route('incomes.index') }}" class="inline-flex items-center rounded-full bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800"><i class="bi bi-arrow-left mr-2"></i>Back to income</a>
    </div>
</section>
@endsection
