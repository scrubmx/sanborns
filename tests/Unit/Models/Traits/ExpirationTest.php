<?php

namespace Tests\Unit\Models\Traits;

use Tests\TestCase;
use Illuminate\Support\Carbon;
use App\Models\Traits\Expiration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExpirationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_has_a_query_scopes_to_retrieve_expired_records()
    {
        ExpirationStub::insert([
            ['expires_at' => Carbon::tomorrow()], // not expired
            ['expires_at' => Carbon::yesterday()], // expired
            ['expires_at' => null], // expired
        ]);

        $this->assertEquals(2, ExpirationStub::expired()->count());
        $this->assertEquals(1, ExpirationStub::notExpired()->count());
    }

    /** @test */
    public function it_has_a_method_to_know_id_it_is_expired()
    {
        $model = (new ExpirationStub)->setAttribute('expires_at', null);
        $this->assertTrue($model->isExpired());
        $this->assertFalse($model->isNotExpired());

        $model->setAttribute('expires_at', Carbon::tomorrow());
        $this->assertFalse($model->isExpired());
        $this->assertTrue($model->isNotExpired());

        $model->setAttribute('expires_at', Carbon::yesterday());
        $this->assertTrue($model->isExpired());
        $this->assertFalse($model->isNotExpired());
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
        Schema::create('expiration_stubs', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        $this->app[Kernel::class]->setArtisan(null);
    }
}

class ExpirationStub extends Model
{
    use Expiration;
}
