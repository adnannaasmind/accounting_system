<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();

        foreach ($companies as $company) {
            // Create 20 customers per company
            for ($i = 1; $i <= 20; $i++) {
                Customer::create([
                    'company_id' => $company->id,
                    'name' => "Customer {$i} - {$company->name}",
                    'email' => "customer{$i}@example.com",
                    'phone' => '+1-555-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'address' => "{$i} Customer Street, City, State ZIP",
                ]);
            }
        }
    }
}
