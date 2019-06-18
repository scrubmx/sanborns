<?php

namespace Tests\Unit\Models\Traits;

use LogicException;
use Tests\TestCase;
use Illuminate\Support\Carbon;
use App\Models\Traits\Immutables;
use Illuminate\Database\Eloquent\Model;

class ImmutablesTest extends TestCase
{
    /** @test */
    public function it_throws_an_exception_if_immutables_property_is_missing()
    {
        $this->expectException(LogicException::class);

        $model = new class extends Model {
            use Immutables;
        };

        $model->year = '2018-01-01 00:00:00';
    }

    /** @test */
    public function it_does_not_allow_to_change_a_property_after_it_is_been_set()
    {
        $model = new class extends Model {
            use Immutables;
            protected $immutables = ['validated_at'];
        };
        $this->assertNull($model->validated_at);

        $model->validated_at = '2018-01-01 00:00:00';
        $this->assertEquals('2018-01-01 00:00:00', $model->validated_at);

        $model->validated_at = null;
        $this->assertNotNull($model->validated_at);
        $this->assertEquals('2018-01-01 00:00:00', $model->validated_at);
    }

    /** @test */
    public function it_works_well_with_attribute_mutators()
    {
        $model = new class extends Model {
            use Immutables;
            protected $immutables = ['validated_at'];

            public function setValidatedAtAttribute($value)
            {
                $this->attributes['validated_at'] = Carbon::parse($value)->addYear();
            }
        };
        $this->assertNull($model->validated_at);

        $model->validated_at = '2018-01-01 00:00:00';
        $this->assertEquals('2019-01-01 00:00:00', $model->validated_at);

        $model->validated_at = null;
        $this->assertEquals('2019-01-01 00:00:00', $model->validated_at);
    }
}
