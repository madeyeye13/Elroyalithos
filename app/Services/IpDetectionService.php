<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class IpDetectionService
{
    private $defaultCountry = 'NG';
    private $cacheMinutes = 60; // Cache IP results for 1 hour

    public function detectCountryFromIp($ip = null)
    {
        $ip = $ip ?: $this->getUserIp();
        
        // Don't detect for local IPs
        if ($this->isLocalIp($ip)) {
            return $this->defaultCountry;
        }

        // Check cache first
        $cacheKey = 'ip_country_' . $ip;
        $cachedResult = Cache::get($cacheKey);
        
        if ($cachedResult) {
            return $cachedResult;
        }

        // Try multiple services for reliability
        $country = $this->tryIpApiCo($ip) 
                ?? $this->tryIpApi($ip) 
                ?? $this->defaultCountry;

        // Cache the result
        Cache::put($cacheKey, $country, now()->addMinutes($this->cacheMinutes));

        return $country;
    }

    private function getUserIp()
    {
        // Check for shared IPs first
        foreach (['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 
                 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 
                 'REMOTE_ADDR'] as $key) {
            if (array_key_exists($key, $_SERVER) && !empty($_SERVER[$key])) {
                $ips = explode(',', $_SERVER[$key]);
                $ip = trim($ips[0]);
                
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }

    private function isLocalIp($ip)
    {
        return in_array($ip, ['127.0.0.1', '::1']) || 
               !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }

    private function tryIpApiCo($ip)
    {
        try {
            $response = Http::timeout(5)->get("https://ipapi.co/{$ip}/country/");
            
            if ($response->successful()) {
                $country = trim($response->body());
                return strlen($country) === 2 ? strtoupper($country) : null;
            }
        } catch (\Exception $e) {
            Log::warning('IP API Co failed: ' . $e->getMessage());
        }

        return null;
    }

    private function tryIpApi($ip)
    {
        try {
            $response = Http::timeout(5)->get("http://ip-api.com/json/{$ip}?fields=countryCode");
            
            if ($response->successful()) {
                $data = $response->json();
                return $data['countryCode'] ?? null;
            }
        } catch (\Exception $e) {
            Log::warning('IP API failed: ' . $e->getMessage());
        }

        return null;
    }

    public function getCurrencyForCountry($countryCode)
    {
        // Map common countries to currencies
        $countryToCurrency = [
            'NG' => 'NGN',
            'GH' => 'GHS', 
            'US' => 'USD',
            'CA' => 'USD',
            'GB' => 'GBP',
            'CM' => 'XAF', // Cameroon
            'KE' => 'KES', // Kenya
            'ZA' => 'USD', // South Africa - use USD
            'AU' => 'USD', // Australia - use USD
        ];

        return $countryToCurrency[$countryCode] ?? 'NGN';
    }
}