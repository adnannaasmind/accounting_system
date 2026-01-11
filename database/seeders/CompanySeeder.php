<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        // Create a test company
        $company = Company::create([
            'name' => 'Acme Corporation',
            'slug' => 'acme-corporation',
            'email' => 'contact@acme.com',
            'phone' => '+1-555-0100',
            'address' => '123 Business St, New York, NY 10001',
            'is_active' => true,
        ]);

        // Attach test user to company
        $user = User::first();
        if ($user) {
            $company->users()->attach($user->id, [
                'role' => 'owner',
            ]);
        }

        // Create another company for multi-tenant testing
        $company2 = Company::create([
            'name' => 'Beta Industries',
            'slug' => 'beta-industries',
            'email' => 'info@beta.com',
            'phone' => '+1-555-0200',
            'address' => '456 Industry Ave, Los Angeles, CA 90001',
            'is_active' => true,
        ]);

        if ($user) {
            $company2->users()->attach($user->id, [
                'role' => 'admin',
            ]);
        }
    }
}
