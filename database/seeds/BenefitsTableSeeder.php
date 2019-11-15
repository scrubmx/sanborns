<?php

use App\Models\Benefit;
use Illuminate\Database\Seeder;

class BenefitsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(Benefit::class)
            ->states('published', 'unexpired')
            ->times(20)
            ->create();
    }
}
