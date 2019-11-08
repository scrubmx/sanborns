<?php

namespace Tests\Unit\Http\Middleware;

use App\Http\Middleware\MustSetPassword;
use App\Models\User;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Router;
use Tests\TestCase;

class MustSetPasswordTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Setup the test environment.
     *
     * @override \Illuminate\Foundation\Testing\TestCase
     *
     * @return void
     */
    protected function setUp() : void
    {
        parent::setUp();

        $this->app[Router::class]
             ->middleware(MustSetPassword::class)
             ->any('/_test/middleware', function () {
                 return response('OK', 200);
             });
    }

    /** @test */
    public function it_redirects_users_with_provisional_password_to_the_edit_password_page()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret']);

        $this->actingAs($user)
             ->get('_test/middleware')
             ->assertRedirect(route('password.create'))
             ->assertSessionHas('status');
    }

    /** @test */
    public function it_redirects_users_to_the_password_create_route()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret']);

        $this->followingRedirects()
             ->actingAs($user)
             ->get('_test/middleware')
             ->assertSuccessful()
             ->assertSessionHas('status')
             ->assertViewIs('auth.passwords.create');
    }

    /** @test */
    public function it_sets_the_intended_url_in_the_session()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret']);

        $this->actingAs($user)
             ->get('/_test/middleware')
             ->assertRedirect(route('password.create'))
             ->assertSessionHas(['url.intended' => url('/_test/middleware')])
             ->assertSessionHas('status');
    }

    /** @test */
    public function it_does_nothing_if_user_does_not_have_a_provisional_password()
    {
        $user = factory(User::class)->create(['provisional_password' => null]);

        $this->actingAs($user)
             ->get('/_test/middleware')
             ->assertOk()
             ->assertSessionMissing('status');
    }

    /** @test */
    public function it_does_nothing_if_the_route_is_edit_password()
    {
        $user = factory(User::class)->create(['provisional_password' => 'something']);

        $this->actingAs($user)
             ->get(route('password.create'))
             ->assertSuccessful()
             ->assertSessionMissing('status')
             ->assertViewIs('auth.passwords.create');
    }

    /** @test */
    public function it_does_nothing_if_the_route_is_logout()
    {
        $user = factory(User::class)->create(['provisional_password' => null]);

        $this->actingAs($user)
             ->post(route('logout'))
             ->assertRedirect('/')
             ->assertSessionMissing('status');

        $this->assertGuest();
    }
}
