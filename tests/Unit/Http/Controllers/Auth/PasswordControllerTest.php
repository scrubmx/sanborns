<?php

namespace Tests\Unit\Http\Controllers\Auth;

use App\Http\Controllers\Auth\PasswordController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_uses_auth_middleware_for_index_and_show_routes()
    {
        $middleware = (new PasswordController())->getMiddleware();

        $this->assertEquals(['middleware' => 'auth', 'options' => []], $middleware[0] ?? []);
    }

    /** @test */
    public function create_redirects_guests_to_the_login_page()
    {
        $this->get(route('password.create'))
             ->assertRedirect('/login');
    }

    /** @test */
    public function create_displays_the_form_to_set_a_password()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret', 'password' => null]);

        $this->actingAs($user)
             ->get(route('password.create'))
             ->assertSuccessful()
             ->assertViewIs('auth.passwords.create');
    }

    /** @test */
    public function store_redirects_guests_to_the_login_page()
    {
        $this->post('password', ['password' => 'different', 'password_confirmation' => 'different'])
             ->assertRedirect('/login');
    }

    /** @test */
    public function store_validates_the_password_attribute_is_required()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret', 'password' => null]);

        $this->actingAs($user)
             ->from(route('password.create'))
             ->post('password', ['password' => null])
             ->assertRedirect(route('password.create'))
             ->assertSessionHasErrors([
                 'password' => trans('validation.required', [
                     'attribute' => trans('validation.attributes.password'),
                 ]),
             ]);
    }

    /** @test */
    public function store_validates_the_password_is_six_characters_long()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret', 'password' => null]);

        $this->actingAs($user)
             ->from(route('password.create'))
             ->post('password', ['password' => 'four'])
             ->assertRedirect(route('password.create'))
             ->assertSessionHasErrors([
                 'password' => trans('validation.min.string', [
                     'attribute' => trans('validation.attributes.password'),
                     'min' => 8,
                 ]),
             ]);
    }

    /** @test */
    public function store_validates_the_password_is_confirmed()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret', 'password' => null]);

        $this->actingAs($user)
             ->from(route('password.create'))
             ->post('password', ['password' => 'different'])
             ->assertRedirect(route('password.create'))
             ->assertSessionHasErrors([
                 'password' => trans('validation.confirmed', [
                     'attribute' => trans('validation.attributes.password'),
                 ]),
             ]);
    }

    /** @test */
    public function store_updates_the_user_password_and_also_resets_the_provisional_password()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret']);

        $this->actingAs($user)
             ->from(route('password.create'))
             ->post('password', ['password' => 'different', 'password_confirmation' => 'different'])
             ->assertRedirect()
             ->assertSessionHasNoErrors()
             ->assertSessionHas(['success' => 'Tu contraseña se actualizo correctamente']);

        $this->assertNull($user->provisional_password);
        $this->assertCredentials(['email' => $user->email, 'password' => 'different']);
    }

    /** @test */
    public function store_redirects_users_to_their_intended_url()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret', 'password' => null]);

        $this->actingAs($user)
             ->withSession(['url.intended' => $intended = url('/')])
             ->from(route('password.create'))
             ->post('password', ['password' => 'different', 'password_confirmation' => 'different'])
             ->assertRedirect('/');
    }
}
