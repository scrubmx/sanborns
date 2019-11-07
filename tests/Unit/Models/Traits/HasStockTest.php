<?php

namespace Tests\Unit\Models\Traits;

use App\Models\Traits\HasStock;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HasStockTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_has_a_query_scopes_to_retrieve_in_stock_records()
    {
        StockStub::insert([
            ['stock' => 42],
            ['stock' => -1],
            ['stock' => null],
        ]);

        $this->assertEquals(1, StockStub::inStock()->count());
    }

    /** @test */
    public function it_has_a_method_to_know_if_it_is_in_stock()
    {
        $model = (new StockStub)->setAttribute('stock', null);
        $this->assertFalse($model->isInStock());

        $model->setAttribute('stock', -1);
        $this->assertFalse($model->isInStock());

        $model->setAttribute('stock', 0);
        $this->assertFalse($model->isInStock());

        $model->setAttribute('stock', 42);
        $this->assertTrue($model->isInStock());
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
        Schema::create('stock_stubs', function (Blueprint $table) {
            $table->increments('id');
            $table->tinyInteger('stock')->unsigned()->nullable();
            $table->timestamps();
        });

        $this->app[Kernel::class]->setArtisan(null);
    }
}

class StockStub extends Model
{
    use HasStock;
}
