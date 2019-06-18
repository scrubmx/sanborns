<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\{ User, Subscription, Cinema, UserEmail };
use Illuminate\Database\Eloquent\Relations\{ BelongsToMany, HasOne, HasMany };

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
    public function it_has_a_method_to_check_if_the_user_is_an_administrator()
    {
        $adminRole = (new \App\Models\Role)->forceFill(['slug' => 'administrator']);
        $admin = (new User)->setRelation('roles', collect([$adminRole]));

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isNotAdmin());
    }

    /** @test */
    public function it_has_a_method_to_check_if_the_user_is_analyst()
    {
        $adminRole = (new \App\Models\Role)->forceFill(['slug' => 'analyst']);
        $admin = (new User)->setRelation('roles', collect([$adminRole]));

        $this->assertTrue($admin->isAnalyst());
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

        $relation = $user->eventsTickets();

        $this->assertInstanceOf(BelongsToMany::class, $relation);
        $this->assertSame('user_ticket', $relation->getTable());
        $this->assertSame('user_ticket.user_id', $relation->getQualifiedForeignPivotKeyName());
        $this->assertSame('user_ticket.ticket_id', $relation->getQualifiedRelatedPivotKeyName());
        $this->assertSame('eventsTickets', $relation->getRelationName());
    }

    /** @test */
    public function it_belongs_to_many_contest_score()
    {
        $user = new User;

        $relation = $user->contestScore();

        $this->assertInstanceOf(BelongsToMany::class, $relation);
        $this->assertSame('user_contest_score', $relation->getTable());
        $this->assertSame('user_contest_score.user_id', $relation->getQualifiedForeignPivotKeyName());
        $this->assertSame('user_contest_score.contest_id', $relation->getQualifiedRelatedPivotKeyName());
        $this->assertSame('contestScore', $relation->getRelationName());
    }

    /** @test */
    public function it_has_many_to_tickets_cinema()
    {
        $user = new User;

        $relation = $user->cinema();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertInstanceOf(Cinema::class, $relation->getRelated());
        $this->assertEquals('user_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_has_many_to_received_emails()
    {
        $user = new User;

        $relation = $user->emails();

        $this->assertInstanceOf(HasMany::class, $relation);
        $this->assertInstanceOf(UserEmail::class, $relation->getRelated());
        $this->assertEquals('user_id', $relation->getForeignKeyName());
    }
}
