<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            ArticlesTableSeeder::class,
            BenefitsTableSeeder::class,
            CancellationReasonsTableSeeder::class,
            ContestsTableSeeder::class,
            EventsTableSeeder::class,
            FaqsTableSeeder::class,
            PagesTableSeeder::class,
            RolesTableSeeder::class,
            UsersTableSeeder::class,
        ]);
    }
}
