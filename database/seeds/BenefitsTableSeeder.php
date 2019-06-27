<?php

use Illuminate\Database\Seeder;
use App\Models\{ Benefit, BenefitCategory };

class BenefitsTableSeeder extends Seeder
{
    /**
     * @var array
     */
    protected $names = [
        ['name' => 'Tradicional'],
        ['name' => 'Plus'],
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach ($this->names as $name) {
            factory(BenefitCategory::class)->create($name);
        }

        $categories = BenefitCategory::get();

        foreach ($categories as $category) {
            factory(Benefit::class)
                ->states('published', 'valid')
                ->create(['category_id' => $category->id]);
        }
    }
}
