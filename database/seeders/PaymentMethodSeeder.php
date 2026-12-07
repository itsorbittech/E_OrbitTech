<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Cash on Delivery',
                'code' => 'cod',
                'is_cod' => true,
                'is_active' => true,
                'sort_order' => 0,
                'description' => 'Pay when you receive your order.',
            ],
            [
                'name' => 'EasyPaisa / JazzCash / Bank Transfer',
                'code' => 'online',
                'is_cod' => false,
                'is_active' => true,
                'sort_order' => 2,
                'description' => 'Online card payments not accepted. Pay via EasyPaisa, JazzCash, or Pakistan bank transfer after shop/WhatsApp verification.',
                'stripe_enabled' => false,
                'stripe_sandbox' => false,
                'stripe_publishable_key' => null,
                'stripe_secret_key' => null,
            ],
        ];

        foreach ($methods as $method) {
            PaymentMethod::updateOrCreate(
                ['code' => $method['code']],
                $method
            );
        }
    }
}
