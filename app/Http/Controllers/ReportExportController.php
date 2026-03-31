<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Income;
use App\Support\CurrencyManager;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    public function expenses(Request $request): StreamedResponse
    {
        return $this->downloadReport(
            $this->filteredRecords(Expense::query(), $request)->latest('date')->get(),
            'expenses-report',
            $request
        );
    }

    public function incomes(Request $request): StreamedResponse
    {
        return $this->downloadReport(
            $this->filteredRecords(Income::query(), $request)->latest('date')->get(),
            'incomes-report',
            $request
        );
    }

    protected function filteredRecords($query, Request $request)
    {
        return $query
            ->where('user_id', Auth::id())
            ->when($request->filled('from'), fn ($builder) => $builder->whereDate('date', '>=', $request->string('from')))
            ->when($request->filled('to'), fn ($builder) => $builder->whereDate('date', '<=', $request->string('to')))
            ->when($request->filled('category'), fn ($builder) => $builder->where('category', $request->string('category')));
    }

    protected function downloadReport(Collection $records, string $filename, Request $request): StreamedResponse
    {
        $currency = CurrencyManager::resolve($request->query('currency', session('currency')));

        return response()->streamDownload(function () use ($records, $currency) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Date',
                'Description',
                'Category',
                'Original Amount',
                'Original Currency',
                'Exchange Rate',
                'Converted Amount',
                'Report Currency',
            ]);

            foreach ($records as $record) {
                fputcsv($handle, [
                    $record->date->format('Y-m-d'),
                    $record->description,
                    $record->category ?: 'Uncategorized',
                    number_format((float) $record->amount, 2, '.', ''),
                    $record->currency,
                    number_format((float) $record->exchange_rate, 4, '.', ''),
                    number_format($record->convertedAmount($currency), 2, '.', ''),
                    $currency,
                ]);
            }

            fclose($handle);
        }, $filename.'-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}