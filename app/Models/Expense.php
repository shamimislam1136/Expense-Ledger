<?php

namespace App\Models;

use App\Support\CurrencyManager;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['user_id', 'amount', 'currency', 'exchange_rate', 'description', 'date', 'category'];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'exchange_rate' => 'decimal:6',
            'date' => 'date',
        ];
    }

    protected function displayCategory(): Attribute
    {
        return Attribute::get(fn () => $this->category ?: 'Uncategorized');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function convertedAmount(?string $currency = null): float
    {
        $currency ??= CurrencyManager::default();

        return round(CurrencyManager::convert((float) $this->amount, $this->currency, $currency, (float) $this->exchange_rate), 2);
    }
}