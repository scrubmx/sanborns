<?php

use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubscriptionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $plan = factory(Plan::class, 'monthly')->create();

        User::all()->each(function (User $user) use ($plan) {
            $user->subscription()->create([
                'id' => 'sub_'.Str::random(18),
                'plan_id' => $plan->id,
                'started_at' => now(),
                'paid_at' => now(),
                'paid_until' => now()->addMonthWithOverflow(),
            ]);
        });
    }
}
