<?php

use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesTableSeeder extends Seeder
{
    /**
     * @var array
     */
    protected $pages = [
        ['title' => 'Aviso de privacidad'],
        ['title' => 'Términos y condiciones'],
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        array_walk($this->pages, function ($attributes) {
            factory(Page::class)->create($attributes);
        });
    }
}
