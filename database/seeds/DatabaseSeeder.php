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
        $this->call(RolesTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(ArticleCategorySeeder::class);
        $this->call(ArticleAuthorSeeder::class);
        $this->call(ArticlesTableSeeder::class);
        $this->call(PagesTableSeeder::class);
        $this->call(EventCategoryTableSeeder::class);
        $this->call(TicketsTableSeeder::class);
        $this->call(BenefitCategoriesTableSeeder::class);
        $this->call(BenefitsTableSeeder::class);
        $this->call(ContestsTableSeeder::class);
        $this->call(CancellationReasonsTableSeeder::class);
        $this->call(FaqTableSeeder::class);
        $this->call(SliderHomeSeeder::class);
        $this->call(ExperienceTableSeeder::class);
        $this->call(CoversTableSeeder::class);
    }
}
