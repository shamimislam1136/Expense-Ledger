<?php

namespace App\Support;

class CurrencyManager
{
    public static function all(): array
    {
        return config('currencies.list', []);
    }

    public static function default(): string
    {
        return config('currencies.default', 'USD');
    }

    public static function codes(): array
    {
        return array_keys(static::all());
    }

    public static function resolve(?string $code): string
    {
        $code = strtoupper((string) $code);

        return array_key_exists($code, static::all()) ? $code : static::default();
    }

    public static function meta(?string $code): array
    {
        $code = static::resolve($code);

        return static::all()[$code];
    }

    public static function rate(?string $code): float
    {
        return (float) static::meta($code)['rate'];
    }

    public static function symbol(?string $code): string
    {
        return static::meta($code)['symbol'];
    }

    public static function format(float $amount, ?string $code): string
    {
        $code = static::resolve($code);
        $symbol = static::symbol($code);

        return match ($code) {
            'USD' => $symbol.number_format($amount, 2),
            'BDT' => $symbol.' '.number_format($amount, 2),
            default => $symbol.' '.number_format($amount, 2),
        };
    }

    public static function convert(float $amount, ?string $fromCode, ?string $toCode, ?float $storedRate = null): float
    {
        $fromRate = $storedRate ?: static::rate($fromCode);
        $toRate = static::rate($toCode);

        if ($toRate === 0.0) {
            return $amount;
        }

        return ($amount * $fromRate) / $toRate;
    }
}
