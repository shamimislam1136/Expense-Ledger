@extends('layouts.app')

@section('title', 'Edit Income')

@section('content')
<section class="mx-auto max-w-3xl rounded-[32px] border border-white/70 bg-white/90 p-5 shadow-[0_30px_80px_-45px_rgba(15,23,42,0.35)] sm:p-8">
    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500 sm:text-sm">Income</p>
    <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950 sm:mt-3 sm:text-3xl">Edit income</h1>
    <p class="mt-2 text-sm leading-6 text-slate-600 sm:mt-3">Keep the original amount intact while your reporting currency stays flexible on overview pages.</p>

    <form action="{{ route('incomes.update', $income) }}" method="POST" class="mt-6 sm:mt-8">
        @csrf
        @method('PUT')
        @include('partials.transaction-form', [
            'record' => $income,
            'submitLabel' => 'Update income',
            'cancelRoute' => route('incomes.index'),
        ])
    </form>
</section>
@endsection
