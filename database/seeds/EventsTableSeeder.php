<?php

use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class EventsTableSeeder extends Seeder
{
    /**
     * @var array
     */
    protected $names = [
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
        foreach ($this->names as $name) {
            factory(EventCategory::class)->create($name);
        }

        $categories = EventCategory::all();

        foreach ($categories as $category) {
            factory(Event::class)
                ->times(4)
                ->states('published', 'unexpired')
                ->create(['category_id' => $category->id]);
        }

        $events = Event::all();

        foreach ($events as $event) {
            factory(Ticket::class)
                ->times(8)
                ->create(['event_id' => $event->id]);
        }
    }
}
