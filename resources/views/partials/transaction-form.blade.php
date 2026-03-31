@php
    $record = $record ?? null;
    $submitLabel = $submitLabel ?? 'Save';
    $cancelRoute = $cancelRoute ?? route('dashboard');
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div class="space-y-2">
        <label for="amount" class="text-sm font-medium text-slate-700">Amount</label>
        <input type="number" step="0.01" min="0" name="amount" id="amount" value="{{ old('amount', $record?->amount) }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-400" required>
        @error('amount')
            <p class="text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>
    <div class="space-y-2">
        <label for="currency" class="text-sm font-medium text-slate-700">Currency</label>
        <select name="currency" id="currency" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-400" required>
            @foreach($currencies as $code => $meta)
                <option value="{{ $code }}" @selected(old('currency', $record?->currency ?? $selectedCurrency) === $code)>{{ $code }} · {{ $meta['name'] }}</option>
            @endforeach
        </select>
        @error('currency')
            <p class="text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>
    <div class="space-y-2 sm:col-span-2">
        <label for="description" class="text-sm font-medium text-slate-700">Description</label>
        <input type="text" name="description" id="description" value="{{ old('description', $record?->description) }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-400" required>
        @error('description')
            <p class="text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>
    <div class="space-y-2">
        <label for="date" class="text-sm font-medium text-slate-700">Date</label>
        <input type="date" name="date" id="date" value="{{ old('date', optional($record?->date)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-400" required>
        @error('date')
            <p class="text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>
    <div class="space-y-2">
        <label for="category" class="text-sm font-medium text-slate-700">Category</label>
        <input type="text" name="category" id="category" value="{{ old('category', $record?->category) }}" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-400" placeholder="Food, Salary, Travel">
        @error('category')
            <p class="text-sm text-rose-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex flex-wrap items-center gap-3 sm:mt-8">
    <button type="submit" class="rounded-full bg-slate-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800"><i class="bi bi-check-circle mr-2"></i>{{ $submitLabel }}</button>
    <a href="{{ $cancelRoute }}" class="rounded-full border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50"><i class="bi bi-x-circle mr-2"></i>Cancel</a>
</div>
