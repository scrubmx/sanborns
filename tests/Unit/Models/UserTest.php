<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\{ User, Subscription };
use Illuminate\Database\Eloquent\Relations\{ BelongsToMany, HasOne };

class UserTest extends TestCase
{
    /** @test */
    public function it_uses_soft_deletes()
    {
        $user = (new User)->setAttribute('deleted_at', '2018-01-01 00:00:00');

        $this->assertArrayHasKey(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($user));
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $user->deleted_at);
    }

    /** @test */
    public function it_has_presenter_collaborator()
    {
        $user = new User;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($user));
        $this->assertInstanceOf(\App\Models\Presenters\UserPresenter::class, $user->present());
    }

    /** @test */
    public function it_has_belongs_to_many_roles()
    {
        $user = new User;

        $relation = $user->roles();

        $this->assertInstanceOf(BelongsToMany::class, $relation);
        $this->assertSame('user_role', $relation->getTable());
        $this->assertSame('user_role.user_id', $relation->getQualifiedForeignPivotKeyName());
        $this->assertSame('user_role.role_id', $relation->getQualifiedRelatedPivotKeyName());
        $this->assertSame('roles', $relation->getRelationName());
    }

    /** @test */
    public function it_has_one_to_subscription()
    {
        $user = new User;

        $relation = $user->subscription();

        $this->assertInstanceOf(HasOne::class, $relation);
        $this->assertInstanceOf(Subscription::class, $relation->getRelated());
        $this->assertEquals('user_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_belongs_to_many_benefits()
    {
        $user = new User;

        $relation = $user->benefits();

        $this->assertInstanceOf(BelongsToMany::class, $relation);
        $this->assertSame('user_benefit', $relation->getTable());
        $this->assertSame('user_benefit.user_id', $relation->getQualifiedForeignPivotKeyName());
        $this->assertSame('user_benefit.benefit_id', $relation->getQualifiedRelatedPivotKeyName());
        $this->assertSame('benefits', $relation->getRelationName());
    }

        /** @test */
    public function it_belongs_to_many_events_tickets()
    {
        $user = new User;

        $relation = $user->tickets();

        $this->assertInstanceOf(BelongsToMany::class, $relation);
        $this->assertSame('user_ticket', $relation->getTable());
        $this->assertSame('user_ticket.user_id', $relation->getQualifiedForeignPivotKeyName());
        $this->assertSame('user_ticket.ticket_id', $relation->getQualifiedRelatedPivotKeyName());
        $this->assertSame('tickets', $relation->getRelationName());
    }
}
