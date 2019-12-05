<?php

namespace Tests\Unit\Models;

use App\Models\Charge;
use Tests\TestCase;

class ChargeTest extends TestCase
{
    /** @test */
    public function it_uses_immutables_trait()
    {
        $charge = new Charge;

        $this->assertArrayHasKey(\App\Models\Traits\Immutables::class, class_uses($charge));
        $this->assertEquals([
            'sanborns_id',
            'transaction_code',
            'response_code',
            'amount',
            'filename_uploaded',
            'filename_response',
        ], $charge->getImmutables());
    }

    /** @test */
    public function it_uses_presentable_trait()
    {
        $charge = new Charge;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($charge));
        $this->assertInstanceOf(\App\Models\Presenters\ChargePresenter::class, $charge->present());
    }

    /** @test */
    public function it_has_const_for_all_different_statuses()
    {
        $this->assertEquals('pending', Charge::STATUS_PENDING);
        $this->assertEquals('approved', Charge::STATUS_APPROVED);
        $this->assertEquals('rejected', Charge::STATUS_REJECTED);
    }

    /** @test */
    public function it_has_const_for_all_different_transaction_codes()
    {
        $this->assertEquals(4120, Charge::TRANSACTION_CODE_SALE);
        $this->assertEquals(4121, Charge::TRANSACTION_CODE_MISAPPLIED);
        $this->assertEquals(4130, Charge::TRANSACTION_CODE_CANCEL);
    }

    /** @test */
    public function it_has_default_attributes()
    {
        $charge = new Charge;

        $this->assertEquals([
            'sku' => Charge::SKU,
            'store' => Charge::STORE,
            'status' => Charge::STATUS_PENDING,
        ], $charge->getAttributes());
    }

    /** @test */
    public function it_has_fillable_attributes()
    {
        $charge = new Charge;

        $this->assertEquals([
            'sanborns_id',
            'sale_date',
            'store',
            'transaction_code',
            'response_code',
            'status',
            'payment_plan',
            'sequence',
            'sku',
            'amount',
            'defer_days',
            'reference',
            'filename_uploaded',
            'filename_response',
        ], $charge->getFillable());
    }

    /** @test */
    public function it_casts_attributes_to_corresponding_types()
    {
        $charge = new Charge;

        $this->assertEquals([
            'id' => 'int',
            'sanborns_id' => 'int',
            'store' => 'int',
            'transaction_code' => 'int',
            'sku' => 'int',
            'amount' => 'int',
            'defer_days' => 'int',
            'sale_date' => 'date',
        ], $charge->getCasts());
    }

    /** @test */
    public function it_belongs_to_a_user()
    {
        $relation = (new Charge)->user();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $relation);
        $this->assertInstanceOf(\App\Models\User::class, $relation->getRelated());
    }
}
