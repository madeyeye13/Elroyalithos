<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Currency;

class CurrencySeeder extends Seeder
{
    public function run()
    {
        $currencies = [
            [
                'code' => 'NGN',
                'name' => 'Nigerian Naira',
                'symbol' => '₦',
                'exchange_rate' => 1.00,
                'countries' => ['NG'],
                'is_active' => true,
                'is_default' => true
            ],
            [
                'code' => 'USD',
                'name' => 'US Dollar',
                'symbol' => '$',
                'exchange_rate' => 0.0013, // Update with current rate
                'countries' => ['US', 'CA'],
                'is_active' => true,
                'is_default' => false
            ],
            [
                'code' => 'GBP',
                'name' => 'British Pound',
                'symbol' => '£',
                'exchange_rate' => 0.0010, // Update with current rate
                'countries' => ['GB'],
                'is_active' => true,
                'is_default' => false
            ],
            [
                'code' => 'GHS',
                'name' => 'Ghanaian Cedi',
                'symbol' => '₵',
                'exchange_rate' => 0.083, // Update with current rate
                'countries' => ['GH'],
                'is_active' => true,
                'is_default' => false
            ],
            [
                'code' => 'XAF',
                'name' => 'CFA Franc',
                'symbol' => 'FCFA',
                'exchange_rate' => 0.75, // Update with current rate
                'countries' => ['CM'],
                'is_active' => true,
                'is_default' => false
            ],
            [
                'code' => 'KES',
                'name' => 'Kenyan Shilling',
                'symbol' => 'KSh',
                'exchange_rate' => 0.16, // Update with current rate
                'countries' => ['KE'],
                'is_active' => true,
                'is_default' => false
            ]
        ];

        foreach ($currencies as $currency) {
            Currency::updateOrCreate(
                ['code' => $currency['code']], 
                $currency
            );
        }
    }
}