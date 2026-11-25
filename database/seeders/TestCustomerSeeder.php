<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Plan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestCustomerSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Selected Plan
            $plan = Plan::findOrFail(
                '01a213a3-481a-7deb-89bd-798c1b024c60'
            );

            // Demo Customer 1
            $user1 = User::firstOrCreate(
                ['mobile' => '9000000001'],
                [
                    'name' => 'Rahul Patil',
                    'email' => 'rahul.demo@branding.com',
                    'password' => 'Customer@123',
                    'role' => 'customer',
                ]
            );

            $customer1 = Customer::firstOrCreate(
                ['user_id' => $user1->id],
                [
                    'business_name' => 'Rahul Mobile Shop',
                    'slug' => 'rahul-mobile-shop',
                    'category' => 'Mobile Shop',
                    'taluka' => 'Yeola',
                    'district' => 'Nashik',
                    'owner_name' => 'Rahul Patil',
                    'designation' => 'Owner',
                    'tagline' => 'Best Mobile Shop',
                    'theme' => 'theme-1',
                    'mobile2' => '9000000011',
                    'whatsapp' => '9000000001',
                    'address' => 'Main Road, Yeola, Nashik',
                    'is_active' => true,
                    'is_published' => false,
                ]
            );

            // Demo Customer 2
            $user2 = User::firstOrCreate(
                ['mobile' => '9000000002'],
                [
                    'name' => 'Amit Shinde',
                    'email' => 'amit.demo@branding.com',
                    'password' => 'Customer@123',
                    'role' => 'customer',
                ]
            );

            $customer2 = Customer::firstOrCreate(
                ['user_id' => $user2->id],
                [
                    'business_name' => 'Amit Graphics',
                    'slug' => 'amit-graphics',
                    'category' => 'Graphics Designer',
                    'taluka' => 'Nashik',
                    'district' => 'Nashik',
                    'owner_name' => 'Amit Shinde',
                    'designation' => 'Owner',
                    'tagline' => 'Creative Design Solutions',
                    'theme' => 'theme-2',
                    'mobile2' => '9000000022',
                    'whatsapp' => '9000000002',
                    'address' => 'College Road, Nashik',
                    'is_active' => true,
                    'is_published' => false,
                ]
            );

            // Create Pending Plan Requests
            foreach ([$customer1, $customer2] as $customer) {

                $customer->planRequests()->firstOrCreate(
                    ['plan_id' => $plan->id],
                    [
                        'plan_price' => $plan->price,
                        'discount_amount' => 0,
                        'discount_reason' => null,
                        'status' => 'pending',
                        'admin_remarks' => 'Demo testing request',
                    ]
                );
            }
        });
    }
}
