@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
{{-- Hero + Quick Actions --}}
<section class="grid gap-6 lg:grid-cols-[1fr_auto]">
    {{-- Hero card --}}
    <div class="rounded-[32px] border border-white/70 bg-white/85 p-5 shadow-[0_30px_80px_-40px_rgba(15,23,42,0.35)] backdrop-blur sm:p-8">
        <div class="flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">
            <div class="xl:max-w-xl">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500 sm:text-sm">Finance overview</p>
                <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl lg:text-4xl xl:text-5xl">Multi-currency reporting without clutter.</h1>
                <p class="mt-3 text-sm leading-7 text-slate-600 sm:mt-4">Track income and expense entries in their original currency, review everything in one selected report currency, and export clean CSV reports anytime.</p>
            </div>
            {{-- Currency selector --}}
            <form method="GET" action="{{ route('dashboard') }}" class="w-full rounded-[28px] border border-slate-200 bg-slate-50 p-4 xl:w-auto xl:shrink-0">
                <label for="currency" class="mb-2 block text-xs font-bold uppercase tracking-[0.22em] text-slate-500">Report currency</label>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <select name="currency" id="currency" class="w-full rounded-full border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-900 outline-none sm:min-w-44">
                        @foreach($currencies as $code => $meta)
                            <option value="{{ $code }}" @selected($selectedCurrency === $code)>{{ $code }} · {{ $meta['name'] }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full rounded-full bg-slate-950 px-6 py-3 text-sm font-semibold text-white transition duration-200 hover:bg-slate-800 flex items-center justify-center gap-2 sm:w-auto whitespace-nowrap"><i class="bi bi-check-lg"></i>Apply</button>
                </div>
            </form>
        </div>

        {{-- Summary cards --}}
        <div class="mt-6 grid gap-4 sm:mt-8 sm:grid-cols-3">
            <article class="rounded-[28px] border border-rose-100 bg-rose-50/80 p-4 sm:p-5">
                <p class="text-sm font-semibold text-rose-500"><i class="bi bi-arrow-down-circle mr-1"></i>Total expenses</p>
                <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950 sm:mt-3 sm:text-3xl">{{ \App\Support\CurrencyManager::format($totalExpenses, $selectedCurrency) }}</p>
            </article>
            <article class="rounded-[28px] border border-emerald-100 bg-emerald-50/80 p-4 sm:p-5">
                <p class="text-sm font-semibold text-emerald-600"><i class="bi bi-arrow-up-circle mr-1"></i>Total income</p>
                <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950 sm:mt-3 sm:text-3xl">{{ \App\Support\CurrencyManager::format($totalIncomes, $selectedCurrency) }}</p>
            </article>
            <article class="rounded-[28px] border border-sky-100 bg-sky-50/80 p-4 sm:p-5">
                <p class="text-sm font-semibold text-sky-600"><i class="bi bi-calculator mr-1"></i>Net balance</p>
                <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950 sm:mt-3 sm:text-3xl">{{ \App\Support\CurrencyManager::format($balance, $selectedCurrency) }}</p>
            </article>
        </div>
    </div>

    {{-- Quick actions sidebar --}}
    <aside class="rounded-[32px] border border-slate-200 bg-slate-950 p-5 text-white shadow-[0_30px_80px_-40px_rgba(15,23,42,0.6)] sm:p-8 lg:w-64 xl:w-72">
        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400 sm:text-sm">Quick actions</p>
        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
            <a href="{{ route('expenses.create') }}" class="rounded-full bg-white px-4 py-3 text-sm font-bold text-slate-950 transition hover:bg-slate-100 text-center"><i class="bi bi-plus-circle mr-2"></i>Add expense</a>
            <a href="{{ route('incomes.create') }}" class="rounded-full border border-white/20 px-4 py-3 text-sm font-bold text-white transition hover:bg-white/10 text-center"><i class="bi bi-plus-circle mr-2"></i>Add income</a>
            <a href="{{ route('reports.expenses.export', ['currency' => $selectedCurrency]) }}" class="rounded-full border border-white/20 px-4 py-3 text-sm font-bold text-white transition hover:bg-white/10 text-center"><i class="bi bi-download mr-2"></i>Export expenses</a>
            <a href="{{ route('reports.incomes.export', ['currency' => $selectedCurrency]) }}" class="rounded-full border border-white/20 px-4 py-3 text-sm font-bold text-white transition hover:bg-white/10 text-center"><i class="bi bi-download mr-2"></i>Export income</a>
        </div>
        <div class="mt-6 rounded-[28px] bg-white/5 p-4 sm:mt-8 sm:p-5">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-400">Recent activity</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                <div>
                    <p class="text-sm text-slate-400">Expenses logged</p>
                    <p class="text-2xl font-bold">{{ $recentExpenses->count() }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-400">Income entries logged</p>
                    <p class="text-2xl font-bold">{{ $recentIncomes->count() }}</p>
                </div>
            </div>
        </div>
    </aside>
</section>

{{-- Charts section --}}
<section class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1.1fr)_minmax(0,.9fr)]">
    {{-- Pie chart + category list --}}
    <div class="rounded-[32px] border border-white/70 bg-white/90 p-5 shadow-[0_30px_80px_-45px_rgba(15,23,42,0.35)] sm:p-6">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-950 sm:text-2xl"><i class="bi bi-pie-chart mr-2"></i>Expense categories</h2>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm">The pie chart is capped on desktop so the full dashboard remains visible in one screen.</p>
        </div>
        <div class="mt-6 grid gap-6 sm:mt-8 lg:grid-cols-[minmax(0,340px)_1fr] lg:items-center">
            <div class="mx-auto h-[260px] w-full max-w-[340px] sm:h-[320px] lg:h-[360px]">
                <canvas id="expenseChart"></canvas>
            </div>
            <div class="grid gap-3">
                @forelse($expenseGroups as $group)
                    <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3">
                        <span class="text-sm font-semibold text-slate-700">{{ $group['category'] }}</span>
                        <span class="text-sm font-bold text-slate-950">{{ \App\Support\CurrencyManager::format($group['total'], $selectedCurrency) }}</span>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 px-4 py-10 text-center text-sm text-slate-500">Add a few categorized expenses to generate the chart.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Monthly flow --}}
    <div class="rounded-[32px] border border-white/70 bg-white/90 p-5 shadow-[0_30px_80px_-45px_rgba(15,23,42,0.35)] sm:p-6">
        <h2 class="text-xl font-bold tracking-tight text-slate-950 sm:text-2xl">Monthly expense flow</h2>
        <div class="mt-5 space-y-4 sm:mt-6">
            @forelse($monthlyExpenses as $month)
                <div>
                    <div class="mb-2 flex items-center justify-between text-sm font-semibold text-slate-600">
                        <span>{{ $month['month'] }}</span>
                        <span>{{ \App\Support\CurrencyManager::format($month['total'], $selectedCurrency) }}</span>
                    </div>
                    <div class="h-3 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-slate-950" style="width: {{ max(12, min(100, $totalExpenses > 0 ? ($month['total'] / $totalExpenses) * 100 : 0)) }}%"></div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 px-4 py-10 text-center text-sm text-slate-500">Monthly summaries will appear once expense records are available.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const expenseChartCanvas = document.getElementById('expenseChart');

    if (expenseChartCanvas) {
        const chartData = @json($expenseGroups);
        const labels = chartData.map((item) => item.category);
        const values = chartData.map((item) => item.total);

        new Chart(expenseChartCanvas.getContext('2d'), {
            type: 'pie',
            data: {
                labels,
                datasets: [{
                    data: values,
                    backgroundColor: ['#0f172a', '#0f766e', '#ea580c', '#2563eb', '#7c3aed', '#be123c', '#0891b2'],
                    borderWidth: 0,
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 18,
                        }
                    }
                }
            }
        });
    }
</script>
@endsection
