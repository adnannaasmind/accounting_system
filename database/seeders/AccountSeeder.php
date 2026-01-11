<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Company;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();

        foreach ($companies as $company) {
            // Asset Accounts
            Account::create([
                'company_id' => $company->id,
                'code' => 'ASSET-' . $company->id . '-001',
                'name' => 'Cash',
                'type' => 'asset',
                'balance' => 100000.00,
                'is_active' => true,
            ]);

            Account::create([
                'company_id' => $company->id,
                'code' => 'ASSET-' . $company->id . '-002',
                'name' => 'Accounts Receivable',
                'type' => 'asset',
                'balance' => 50000.00,
                'is_active' => true,
            ]);

            Account::create([
                'company_id' => $company->id,
                'code' => 'ASSET-' . $company->id . '-003',
                'name' => 'Inventory',
                'type' => 'asset',
                'balance' => 75000.00,
                'is_active' => true,
            ]);

            // Liability Accounts
            Account::create([
                'company_id' => $company->id,
                'code' => 'LIAB-' . $company->id . '-001',
                'name' => 'Accounts Payable',
                'type' => 'liability',
                'balance' => 30000.00,
                'is_active' => true,
            ]);

            Account::create([
                'company_id' => $company->id,
                'code' => 'LIAB-' . $company->id . '-002',
                'name' => 'Loans Payable',
                'type' => 'liability',
                'balance' => 100000.00,
                'is_active' => true,
            ]);

            // Equity Accounts
            Account::create([
                'company_id' => $company->id,
                'code' => 'EQUITY-' . $company->id . '-001',
                'name' => 'Capital',
                'type' => 'equity',
                'balance' => 200000.00,
                'is_active' => true,
            ]);

            // Revenue Accounts
            Account::create([
                'company_id' => $company->id,
                'code' => 'REV-' . $company->id . '-001',
                'name' => 'Sales Revenue',
                'type' => 'revenue',
                'balance' => 0.00,
                'is_active' => true,
            ]);

            // Expense Accounts
            Account::create([
                'company_id' => $company->id,
                'code' => 'EXP-' . $company->id . '-001',
                'name' => 'Operating Expenses',
                'type' => 'expense',
                'balance' => 0.00,
                'is_active' => true,
            ]);
        }
    }
}
