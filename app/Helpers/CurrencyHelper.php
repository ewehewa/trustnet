<?php

if (! function_exists('money')) {
    function money(?float $usdAmount, ?string $currency = null): string
    {
        return app(\App\Services\CurrencyService::class)->format($usdAmount ?? 0, $currency);
    }
}
