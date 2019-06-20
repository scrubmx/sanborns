<?php

namespace Tests\Unit\Policies;

use Tests\TestCase;
use App\Policies\Policy;
use App\Policies\UserEmailPolicy;
use App\Models\{ User, UserEmail };
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserEmailPolicyTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_extends_the_abstract_policy_class()
    {
        $this->assertInstanceOf(Policy::class, new UserEmailPolicy);
    }

    /** @test */
    public function it_has_necessary_methods_so_before_can_be_called()
    {
        $policy = new UserEmailPolicy;

        $this->assertTrue(method_exists($policy, 'viewAny'));
        $this->assertTrue(method_exists($policy, 'view'));
        $this->assertTrue(method_exists($policy, 'create'));
        $this->assertTrue(method_exists($policy, 'update'));
        $this->assertTrue(method_exists($policy, 'delete'));
        $this->assertTrue(method_exists($policy, 'restore'));
        $this->assertTrue(method_exists($policy, 'forceDelete'));
    }

    /** @test */
    public function view_allows_admins_to_view_user_emails()
    {
        $email = factory(UserEmail::class)->create();
        $admin = factory(User::class)->state('admin')->create();

        $allows = Gate::forUser($admin)->allows('view', $email);

        $this->assertTrue($allows);
    }
}
