<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Support\CurrencyManager;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $selectedCurrency = CurrencyManager::resolve($request->query('currency', session('currency')));
        session(['currency' => $selectedCurrency]);

        $expenses = Expense::query()
            ->where('user_id', $user->id)
            ->when($request->filled('from'), fn ($query) => $query->whereDate('date', '>=', $request->string('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('date', '<=', $request->string('to')))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')))
            ->latest('date')
            ->get();

        return view('expenses.index', [
            'expenses' => $expenses,
            'selectedCurrency' => $selectedCurrency,
            'currencies' => CurrencyManager::all(),
            'categories' => Expense::query()->where('user_id', $user->id)->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
            'filters' => $request->only(['from', 'to', 'category']),
            'totalExpenses' => $expenses->sum(fn (Expense $expense) => $expense->convertedAmount($selectedCurrency)),
        ]);
    }

    public function create(): View
    {
        return view('expenses.create', [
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

        Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense added successfully.');
    }

    public function show(string $id): View
    {
        $expense = Expense::where('user_id', Auth::id())->findOrFail($id);

        return view('expenses.show', [
            'expense' => $expense,
            'selectedCurrency' => CurrencyManager::resolve(session('currency')),
        ]);
    }

    public function edit(string $id): View
    {
        $expense = Expense::where('user_id', Auth::id())->findOrFail($id);

        return view('expenses.edit', [
            'expense' => $expense,
            'currencies' => CurrencyManager::all(),
            'selectedCurrency' => CurrencyManager::resolve(session('currency')),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $expense = Expense::where('user_id', Auth::id())->findOrFail($id);
        $validated = $this->validatePayload($request);
        $validated['currency'] = CurrencyManager::resolve($validated['currency']);
        $validated['exchange_rate'] = CurrencyManager::rate($validated['currency']);

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
    }

    public function destroy(string $id)
    {
        $expense = Expense::where('user_id', Auth::id())->findOrFail($id);
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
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