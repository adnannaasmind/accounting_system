<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();

        foreach ($companies as $company) {
            $customers = $company->customers;
            
            if ($customers->isEmpty()) {
                continue;
            }

            // Create 100 orders per company (for testing with large dataset)
            // In production, you might want 10,000+
            $orderCount = 100;

            for ($i = 1; $i <= $orderCount; $i++) {
                $customer = $customers->random();
                
                $order = Order::create([
                    'company_id' => $company->id,
                    'customer_id' => $customer->id,
                    'order_number' => 'ORD-' . $company->id . '-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                    'order_date' => now()->subDays(rand(0, 365)),
                    'total_amount' => 0, // Will be calculated
                    'status' => collect(['pending', 'completed', 'cancelled'])->random(),
                    'notes' => "Order #{$i} for {$customer->name}",
                ]);

                // Create 1-5 items per order
                $itemCount = rand(1, 5);
                $totalAmount = 0;

                for ($j = 1; $j <= $itemCount; $j++) {
                    $quantity = rand(1, 10);
                    $unitPrice = rand(10, 1000) + (rand(0, 99) / 100);
                    $itemTotal = round($quantity * $unitPrice, 2);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'item_name' => "Product {$j}",
                        'description' => "Description for Product {$j}",
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $itemTotal,
                    ]);

                    $totalAmount += $itemTotal;
                }

                // Update order total
                $order->update([
                    'total_amount' => round($totalAmount, 2),
                ]);
            }
        }
    }
}
