@extends('layouts.app')

@section('title', 'Expenses')

@section('content')
<section class="grid gap-4 sm:gap-6 xl:grid-cols-[minmax(0,.78fr)_minmax(0,1.22fr)]">

    {{-- Filter panel --}}
    <div class="rounded-[32px] border border-white/70 bg-white/90 p-4 shadow-[0_30px_80px_-45px_rgba(15,23,42,0.35)] sm:p-6">
        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500 sm:text-sm">Expense report</p>
        <div class="mt-3 flex flex-wrap items-start justify-between gap-3 sm:gap-4">
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-950 sm:text-2xl lg:text-3xl">Expenses</h1>
                <p class="mt-1 text-xs text-slate-600 sm:mt-2 sm:text-sm">Filter transactions, review totals in one currency, and export the visible report.</p>
            </div>
            <a href="{{ route('expenses.create') }}" class="shrink-0 rounded-full bg-slate-950 px-4 py-2.5 text-xs font-semibold text-white sm:px-5 sm:py-3 sm:text-sm whitespace-nowrap"><i class="bi bi-plus-circle mr-1 sm:mr-2"></i><span class="hidden sm:inline">Add expense</span><span class="sm:hidden">Add</span></a>
        </div>

        <div class="mt-4 rounded-[28px] border border-rose-100 bg-rose-50/80 p-4 sm:mt-6 sm:p-5 lg:mt-8">
            <p class="text-xs font-semibold text-rose-500 sm:text-sm">Filtered total</p>
            <p class="mt-1 text-xl font-extrabold tracking-tight text-slate-950 sm:mt-2 sm:text-2xl lg:text-3xl">{{ \App\Support\CurrencyManager::format($totalExpenses, $selectedCurrency) }}</p>
        </div>

        <form method="GET" action="{{ route('expenses.index') }}" class="mt-4 grid gap-3 sm:mt-6 sm:gap-4 lg:mt-8">
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="space-y-1.5 sm:space-y-2">
                    <label for="from" class="text-xs font-medium text-slate-700 sm:text-sm">From</label>
                    <input type="date" name="from" id="from" value="{{ $filters['from'] ?? '' }}" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs outline-none sm:rounded-2xl sm:px-4 sm:py-3 sm:text-sm">
                </div>
                <div class="space-y-1.5 sm:space-y-2">
                    <label for="to" class="text-xs font-medium text-slate-700 sm:text-sm">To</label>
                    <input type="date" name="to" id="to" value="{{ $filters['to'] ?? '' }}" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs outline-none sm:rounded-2xl sm:px-4 sm:py-3 sm:text-sm">
                </div>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="space-y-1.5 sm:space-y-2">
                    <label for="category" class="text-xs font-medium text-slate-700 sm:text-sm">Category</label>
                    <select name="category" id="category" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs outline-none sm:rounded-2xl sm:px-4 sm:py-3 sm:text-sm">
                        <option value="">All categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-1.5 sm:space-y-2">
                    <label for="currency" class="text-xs font-medium text-slate-700 sm:text-sm">Report currency</label>
                    <select name="currency" id="currency" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs outline-none sm:rounded-2xl sm:px-4 sm:py-3 sm:text-sm">
                        @foreach($currencies as $code => $meta)
                            <option value="{{ $code }}" @selected($selectedCurrency === $code)>{{ $code }} · {{ $meta['name'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 sm:gap-3">
                <button type="submit" class="rounded-full bg-slate-950 px-4 py-2.5 text-xs font-semibold text-white sm:px-5 sm:py-3 sm:text-sm"><i class="bi bi-funnel mr-1 sm:mr-2"></i>Apply</button>
                <a href="{{ route('expenses.index') }}" class="rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-700 sm:px-5 sm:py-3 sm:text-sm"><i class="bi bi-arrow-clockwise mr-1 sm:mr-2"></i>Reset</a>
                <a href="{{ route('reports.expenses.export', request()->query()) }}" class="rounded-full border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-700 sm:px-5 sm:py-3 sm:text-sm"><i class="bi bi-download mr-1 sm:mr-2"></i><span class="hidden sm:inline">Export CSV</span><span class="sm:hidden">Export</span></a>
            </div>
        </form>
    </div>

    {{-- Records panel --}}
    <div class="rounded-[32px] border border-white/70 bg-white/90 p-3 shadow-[0_30px_80px_-45px_rgba(15,23,42,0.35)] sm:p-5 lg:p-6">
        @if($expenses->isEmpty())
            <div class="rounded-[28px] border border-dashed border-slate-200 px-4 py-12 text-center sm:px-6 sm:py-16">
                <p class="text-sm font-semibold text-slate-700">No expenses found for this report.</p>
                <p class="mt-1 text-xs text-slate-500 sm:mt-2 sm:text-sm">Try a different filter or add a new expense record.</p>
            </div>
        @else
            <div class="overflow-hidden rounded-[28px] border border-slate-100">
                {{-- Table layout for 768px+ --}}
                <div class="hidden sm:block">
                    {{-- Table header --}}
                    <div class="grid grid-cols-[1.2fr_1.5fr_0.9fr_0.9fr_auto] gap-3 bg-slate-50 px-4 py-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500 lg:px-5 lg:py-4 lg:gap-4">
                        <span>Amount</span>
                        <span>Description</span>
                        <span>Date</span>
                        <span>Category</span>
                        <span>Actions</span>
                    </div>
                    {{-- Table body --}}
                    <div class="divide-y divide-slate-100">
                        @foreach($expenses as $expense)
                            <article class="grid grid-cols-[1.2fr_1.5fr_0.9fr_0.9fr_auto] gap-3 px-4 py-4 text-sm lg:gap-4 lg:px-5 lg:py-5">
                                {{-- Amount --}}
                                <div>
                                    <p class="text-xs font-bold text-rose-500 lg:text-sm">{{ \App\Support\CurrencyManager::format($expense->convertedAmount($selectedCurrency), $selectedCurrency) }}</p>
                                    <p class="mt-0.5 text-[10px] text-slate-500 lg:text-xs">{{ \App\Support\CurrencyManager::format((float) $expense->amount, $expense->currency) }}</p>
                                </div>
                                {{-- Description --}}
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-slate-900 lg:text-sm">{{ $expense->description }}</p>
                                    <p class="mt-0.5 text-[10px] text-slate-500 lg:text-xs">Rate: {{ number_format((float) $expense->exchange_rate, 4) }}</p>
                                </div>
                                {{-- Date --}}
                                <p class="text-xs font-medium text-slate-600 lg:text-sm">{{ $expense->date->format('M d, Y') }}</p>
                                {{-- Category --}}
                                <p class="text-xs font-medium text-slate-600 lg:text-sm">{{ $expense->display_category }}</p>
                                {{-- Actions --}}
                                <div class="flex items-center gap-2 text-xs font-semibold lg:text-sm">
                                    <a href="{{ route('expenses.show', $expense) }}" class="text-slate-900 hover:text-slate-600"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('expenses.edit', $expense) }}" class="text-slate-500 hover:text-slate-700"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-700"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                {{-- Card layout for mobile (<768px) --}}
                <div class="divide-y divide-slate-100 sm:hidden">
                    @foreach($expenses as $expense)
                        <article class="px-4 py-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold text-rose-500">{{ \App\Support\CurrencyManager::format($expense->convertedAmount($selectedCurrency), $selectedCurrency) }}</p>
                                    <p class="mt-0.5 text-xs text-slate-500">{{ \App\Support\CurrencyManager::format((float) $expense->amount, $expense->currency) }}</p>
                                </div>
                                <div class="flex shrink-0 gap-3 text-sm font-semibold">
                                    <a href="{{ route('expenses.show', $expense) }}" class="text-slate-900"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('expenses.edit', $expense) }}" class="text-slate-500"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('expenses.destroy', $expense) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                            <p class="mt-2 truncate text-sm font-semibold text-slate-900">{{ $expense->description }}</p>
                            <div class="mt-2 flex items-center gap-3 text-xs text-slate-600">
                                <span><i class="bi bi-calendar3 mr-1"></i>{{ $expense->date->format('M d, Y') }}</span>
                                <span><i class="bi bi-tag mr-1"></i>{{ $expense->display_category }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection