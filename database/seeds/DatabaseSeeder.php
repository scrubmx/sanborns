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
            TriviaTableSeeder::class,
            EventsTableSeeder::class,
            ExperiencesTableSeeder::class,
            RolesTableSeeder::class,
            StatesTableSeeder::class,
            UsersTableSeeder::class,
            SubscriptionsTableSeeder::class,
        ]);
    }
}
