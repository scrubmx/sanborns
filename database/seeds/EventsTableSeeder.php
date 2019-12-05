<?php

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventTicket;
use Illuminate\Database\Seeder;

class EventsTableSeeder extends Seeder
{
    /**
     * @var array
     */
    protected $categories = [
        ['name' => 'Cine'],
        ['name' => 'Deportivo'],
        ['name' => 'Especiales'],
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach ($this->categories as $attributes) {
            $category = factory(EventCategory::class)->create($attributes);

            factory(Event::class)
                ->states('published', 'unexpired')
                ->create(['category_id' => $category->id])
                ->each(function (Event $event) {
                    factory(EventTicket::class)->times(4)->create(['event_id' => $event->id]);
                });
        }
    }
}
