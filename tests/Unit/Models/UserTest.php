<?php

namespace Tests\Unit\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Tests\TestCase;

class UserTest extends TestCase
{
    /** @test */
    public function it_uses_broadcasts_trait()
    {
        $user = (new User)->setAttribute('id', 42);

        $this->assertArrayHasKey(\App\Models\Traits\Broadcasts::class, class_uses($user));
        $this->assertEquals('App.Models.User.42', $user->broadcastChannel());
    }

    /** @test */
    public function it_uses_immutables_trait()
    {
        $user = new User;

        $this->assertArrayHasKey(\App\Models\Traits\Immutables::class, class_uses($user));
        $this->assertContains('first_login', $user->getImmutables());
    }

    /** @test */
    public function it_uses_presentable_trait()
    {
        $user = new User;

        $this->assertArrayHasKey(\App\Models\Traits\Presentable::class, class_uses($user));
        $this->assertInstanceOf(\App\Models\Presenters\UserPresenter::class, $user->present());
    }

    /** @test */
    public function it_uses_notifiable_trait()
    {
        $this->assertArrayHasKey(\Illuminate\Notifications\Notifiable::class, class_uses(new User));
    }

    /** @test */
    public function it_uses_searchable_trait()
    {
        $user = new User;

        $this->assertArrayHasKey(\Laravel\Scout\Searchable::class, class_uses($user));
        $this->assertTrue($user->shouldBeSearchable());
    }

    /** @test */
    public function it_uses_soft_deletes_trait()
    {
        $user = new User;

        $this->assertArrayHasKey(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses($user));
        $this->assertContains('deleted_at', $user->getDates());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $user = new User;

        $this->assertEquals($user->getFillable(), [
            'sanborns_id',
            'name',
            'email',
            'phone',
            'state',
            'birthday',
            'password',
            'provisional_password',
        ]);
    }

    /** @test */
    public function it_hides_password_and_remember_token_from_serialization()
    {
        $hidden = (new User)->getHidden();

        $this->assertContains('password', $hidden);
        $this->assertContains('remember_token', $hidden);
    }

    /** @test */
    public function it_has_the_first_login_and_last_login_in_the_dates_array()
    {
        $dates = (new User)->getDates();

        $this->assertContains('first_login', $dates);
        $this->assertContains('last_login', $dates);
    }

    /** @test */
    public function it_a_preferred_locale()
    {
        $this->assertEquals('es', (new User)->preferredLocale());
    }

    /** @test */
    public function it_can_check_if_it_is_the_owner_of_another_model()
    {
        $user = (new User)->setAttribute('id', 1);

        $model1 = new class extends Model {
            protected $attributes = ['user_id' => 1];
        };

        $model2 = new class extends Model {
            protected $attributes = ['user_id' => 2];
        };

        $this->assertTrue($user->owns($model1));
        $this->assertFalse($user->owns($model2));
    }

    /** @test */
    public function it_belongs_to_many_roles()
    {
        $relation = (new User)->roles();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsToMany::class, $relation);
        $this->assertEquals('user_role', $relation->getTable());
        $this->assertEquals('user_role.user_id', $relation->getQualifiedForeignPivotKeyName());
        $this->assertEquals('user_role.role_id', $relation->getQualifiedRelatedPivotKeyName());
        $this->assertEquals('roles', $relation->getRelationName());
    }

    /** @test */
    public function it_has_one_to_subscription()
    {
        $relation = (new User)->subscription();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasOne::class, $relation);
        $this->assertInstanceOf(\App\Models\Subscription::class, $relation->getRelated());
        $this->assertEquals('user_id', $relation->getForeignKeyName());
    }

    /** @test */
    public function it_has_many_events_tickets()
    {
        $relation = (new User)->tickets();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $relation);
        $this->assertSame('user_id', $relation->getForeignKeyName());
        $this->assertSame('id', $relation->getLocalKeyName());
        $this->assertEquals(new \App\Models\EventTicket, $relation->getRelated());
    }

    /** @test */
    public function it_belongs_to_many_benefits()
    {
        $relation = (new User)->benefits();

        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsToMany::class, $relation);
        $this->assertSame('user_benefit', $relation->getTable());
        $this->assertSame('user_benefit.user_id', $relation->getQualifiedForeignPivotKeyName());
        $this->assertSame('user_benefit.benefit_id', $relation->getQualifiedRelatedPivotKeyName());
        $this->assertSame('benefits', $relation->getRelationName());
    }
}
