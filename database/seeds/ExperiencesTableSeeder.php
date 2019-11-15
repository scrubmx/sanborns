<?php

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperiencesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(Experience::class)
            ->states('published', 'unexpired')
            ->times(20)
            ->create();
    }
}
