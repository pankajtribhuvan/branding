<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $plans = [
            [
                'plan' => 'Basic',
                'price' => 999,
                'duration_months' => 12,
                'photo_limit' => 8,
                'video_limit' => 8,
                'is_ads' => false,
                'is_inquiry_form' => false,
                'is_google_review' => false,
                'is_wp_autoreply' => false,
                'is_active' => true,
            ],
            [
                'plan' => 'Advance',
                'price' => 1499,
                'duration_months' => 12,
                'photo_limit' => 25,
                'video_limit' => 25,
                'is_ads' => false,
                'is_inquiry_form' => true,
                'is_google_review' => true,
                'is_wp_autoreply' => false,
                'is_active' => true,
            ],
            [
                'plan' => 'Premium',
                'price' => 1999,
                'duration_months' => 12,
                'photo_limit' => 50,
                'video_limit' => 50,
                'is_ads' => true,
                'is_inquiry_form' => true,
                'is_google_review' => true,
                'is_wp_autoreply' => true,
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            $existingPlan = DB::table('plans')
                ->where('plan', $plan['plan'])
                ->first();

            DB::table('plans')->updateOrInsert(
                ['plan' => $plan['plan']],
                array_merge($plan, [
                    'updated_at' => $now,
                    'created_at' => $existingPlan?->created_at ?? $now,
                ]) + [
                    'id' => (string) Str::uuid(),
                ]
            );
        }
    }
}
