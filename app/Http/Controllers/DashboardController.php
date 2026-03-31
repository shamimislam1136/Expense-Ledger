<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Income;
use App\Support\CurrencyManager;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = Auth::user();
        $selectedCurrency = CurrencyManager::resolve($request->query('currency', session('currency')));
        session(['currency' => $selectedCurrency]);

        $expenses = Expense::query()->where('user_id', $user->id)->latest('date')->get();
        $incomes = Income::query()->where('user_id', $user->id)->latest('date')->get();

        $totalExpenses = $expenses->sum(fn (Expense $expense) => $expense->convertedAmount($selectedCurrency));
        $totalIncomes = $incomes->sum(fn (Income $income) => $income->convertedAmount($selectedCurrency));
        $balance = $totalIncomes - $totalExpenses;

        $expenseGroups = $expenses
            ->groupBy(fn (Expense $expense) => $expense->category ?: 'Uncategorized')
            ->map(fn ($items, $category) => [
                'category' => $category,
                'total' => round($items->sum(fn (Expense $expense) => $expense->convertedAmount($selectedCurrency)), 2),
            ])
            ->values();

        $monthlyExpenses = $expenses
            ->groupBy(fn (Expense $expense) => $expense->date->format('M Y'))
            ->map(fn ($items, $month) => [
                'month' => $month,
                'total' => round($items->sum(fn (Expense $expense) => $expense->convertedAmount($selectedCurrency)), 2),
            ])
            ->take(6)
            ->values();

        return view('dashboard', [
            'selectedCurrency' => $selectedCurrency,
            'currencies' => CurrencyManager::all(),
            'totalExpenses' => $totalExpenses,
            'totalIncomes' => $totalIncomes,
            'balance' => $balance,
            'expenseGroups' => $expenseGroups,
            'monthlyExpenses' => $monthlyExpenses,
            'recentExpenses' => $expenses->take(5),
            'recentIncomes' => $incomes->take(5),
        ]);
    }
}