<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Support\CurrencyManager;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $selectedCurrency = CurrencyManager::resolve($request->query('currency', session('currency')));
        session(['currency' => $selectedCurrency]);

        $incomes = Income::query()
            ->where('user_id', $user->id)
            ->when($request->filled('from'), fn ($query) => $query->whereDate('date', '>=', $request->string('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('date', '<=', $request->string('to')))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')))
            ->latest('date')
            ->get();

        return view('incomes.index', [
            'incomes' => $incomes,
            'selectedCurrency' => $selectedCurrency,
            'currencies' => CurrencyManager::all(),
            'categories' => Income::query()->where('user_id', $user->id)->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
            'filters' => $request->only(['from', 'to', 'category']),
            'totalIncomes' => $incomes->sum(fn (Income $income) => $income->convertedAmount($selectedCurrency)),
        ]);
    }

    public function create(): View
    {
        return view('incomes.create', [
            'currencies' => CurrencyManager::all(),
            'selectedCurrency' => CurrencyManager::resolve(session('currency')),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatePayload($request);
        $validated['user_id'] = Auth::id();
        $validated['currency'] = CurrencyManager::resolve($validated['currency']);
        $validated['exchange_rate'] = CurrencyManager::rate($validated['currency']);

        Income::create($validated);

        return redirect()->route('incomes.index')->with('success', 'Income added successfully.');
    }

    public function show(string $id): View
    {
        $income = Income::where('user_id', Auth::id())->findOrFail($id);

        return view('incomes.show', [
            'income' => $income,
            'selectedCurrency' => CurrencyManager::resolve(session('currency')),
        ]);
    }

    public function edit(string $id): View
    {
        $income = Income::where('user_id', Auth::id())->findOrFail($id);

        return view('incomes.edit', [
            'income' => $income,
            'currencies' => CurrencyManager::all(),
            'selectedCurrency' => CurrencyManager::resolve(session('currency')),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $income = Income::where('user_id', Auth::id())->findOrFail($id);
        $validated = $this->validatePayload($request);
        $validated['currency'] = CurrencyManager::resolve($validated['currency']);
        $validated['exchange_rate'] = CurrencyManager::rate($validated['currency']);

        $income->update($validated);

        return redirect()->route('incomes.index')->with('success', 'Income updated successfully.');
    }

    public function destroy(string $id)
    {
        $income = Income::where('user_id', Auth::id())->findOrFail($id);
        $income->delete();

        return redirect()->route('incomes.index')->with('success', 'Income deleted successfully.');
    }

    protected function validatePayload(Request $request): array
    {
        return $request->validate([
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'description' => 'required|string|max:255',
            'date' => 'required|date',
            'category' => 'nullable|string|max:255',
        ]);
    }
}