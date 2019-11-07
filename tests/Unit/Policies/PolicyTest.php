<?php

namespace Tests\Unit\Policies;

use App\Models\User;
use App\Policies\Policy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function before_method_returns_true_for_admin_users()
    {
        $user = factory(User::class)->states('admin')->create();
        $policy = new class extends Policy {
            //
        };

        $this->assertTrue($policy->before($user));
    }

    /** @test */
    public function before_method_returns_true_for_developer_users()
    {
        $user = factory(User::class)->states('developer')->create();
        $policy = new class extends Policy {
            //
        };

        $this->assertTrue($policy->before($user));
    }

    /** @test */
    public function before_method_returns_by_null_if_authorization_fails()
    {
        $user = factory(User::class)->create();
        $policy = new class extends Policy {
            //
        };

        $this->assertNull($policy->before($user));
    }
}
