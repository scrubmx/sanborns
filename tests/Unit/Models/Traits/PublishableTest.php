<?php

namespace Tests\Unit\Models\Traits;

use App\Models\Traits\Publishable;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PublishableTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_adds_published_at_to_the_dates_array()
    {
        $model = new PublishableStub;

        $this->assertContains('published_at', $model->getDates());
    }

    /** @test */
    public function it_has_a_publish_method()
    {
        Event::fake();
        $model = new PublishableStub;

        $model->publish();

        $this->assertTrue($model->exists);
        $this->assertNotNull($model->published_at);
        Event::assertDispatched('eloquent.publishing: '.PublishableStub::class);
        Event::assertDispatched('eloquent.published: '.PublishableStub::class);
    }

    /** @test */
    public function it_has_a_query_scopes_to_retrieve_published_records()
    {
        PublishableStub::insert([
            ['published_at' => now()],
            ['published_at' => null],
            ['published_at' => null],
        ]);

        $this->assertEquals(1, PublishableStub::published()->count());
        $this->assertEquals(2, PublishableStub::notPublished()->count());
    }

    /** @test */
    public function it_does_not_override_published_at_timestamp_if_is_dirty_attribute()
    {
        $model = (new PublishableStub)->setAttribute('published_at', '1999-01-01 00:00:00');

        $model->publish();

        $this->assertEquals('1999-01-01 00:00:00', $model->published_at);
    }

    /** @test */
    public function it_adds_to_the_observable_events()
    {
        $model = new PublishableStub;

        $this->assertContains('publishing', $model->getObservableEvents());
        $this->assertContains('published', $model->getObservableEvents());
    }

    /** @test */
    public function it_knows_if_it_has_been_published()
    {
        $model = new PublishableStub;
        $this->assertFalse($model->isPublished());
        $this->assertTrue($model->isNotPublished());

        $model->setAttribute('published_at', now());

        $this->assertTrue($model->isPublished());
        $this->assertFalse($model->isNotPublished());
    }

    /** @test */
    public function it_has_a_set_published_at_method()
    {
        $model = new PublishableStub;

        $result = $model->setPublishedAt('2018-12-01 00:00:00');

        $this->assertEquals('2018-12-01 00:00:00', $model->published_at);
        $this->assertTrue($result->is($model));
    }

    /**
     * Refresh the in-memory database.
     *
     * @override \Illuminate\Foundation\Testing\RefreshDatabase
     *
     * @return void
     */
    protected function refreshDatabase()
    {
        Schema::create('publishable_stubs', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        $this->app[Kernel::class]->setArtisan(null);
    }
}

class PublishableStub extends Model
{
    use Publishable;
}
