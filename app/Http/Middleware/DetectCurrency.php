<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Currency;
use App\Services\IpDetectionService;
use Illuminate\Http\Request;

class DetectCurrency
{
    protected $ipDetectionService;

    public function __construct(IpDetectionService $ipDetectionService)
    {
        $this->ipDetectionService = $ipDetectionService;
    }

    public function handle(Request $request, Closure $next)
    {
        // Skip for API routes or if currency already set
        if ($request->is('api/*') || session()->has('currency')) {
            return $next($request);
        }

        // Detect country from IP
        $detectedCountry = $this->ipDetectionService->detectCountryFromIp();
        
        // Get currency for country
        $currency = Currency::getByCountry($detectedCountry);
        
        // Fallback to default currency
        if (!$currency) {
            $currency = Currency::getDefault();
        }

        // Store in session
        session([
            'currency_id' => $currency->id,
            'currency_code' => $currency->code,
            'currency_symbol' => $currency->symbol,
            'detected_country' => $detectedCountry,
        ]);

        return $next($request);
    }
}