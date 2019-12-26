<?php

namespace Tests\Unit\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function create_redirects_guests_to_the_login_page()
    {
        $this->get('password/create')
             ->assertRedirect('/login');
    }

    /** @test */
    public function create_displays_the_form_to_set_a_password()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret', 'password' => null]);

        $this->actingAs($user)
             ->get('password/create')
             ->assertSuccessful()
             ->assertViewIs('auth.passwords.create');
    }

    /** @test */
    public function store_redirects_guests_to_the_login_page()
    {
        $this->post('password', ['password' => 'updated', 'password_confirmation' => 'updated'])
             ->assertRedirect('/login');
    }

    /** @test */
    public function store_validates_the_password_attribute_is_required()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret', 'password' => null]);

        $this->actingAs($user)
             ->from('password/create')
             ->post('password', ['password' => null])
             ->assertRedirect('password/create')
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
             ->from('password/create')
             ->post('password', ['password' => 'four'])
             ->assertRedirect('password/create')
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
             ->from('password/create')
             ->post('password', ['password' => 'updated'])
             ->assertRedirect('password/create')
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
             ->from('password/create')
             ->post('password', ['password' => 'updated', 'password_confirmation' => 'updated'])
             ->assertRedirect()
             ->assertSessionHasNoErrors()
             ->assertSessionHas(['success' => 'Tu contraseña se actualizo correctamente']);

        $this->assertNull($user->provisional_password);
        $this->assertCredentials(['email' => $user->email, 'password' => 'updated']);
    }

    /** @test */
    public function store_redirects_users_to_their_intended_url()
    {
        $user = factory(User::class)->create(['provisional_password' => 'secret', 'password' => null]);

        $this->actingAs($user)
             ->withSession(['url.intended' => $intended = url('/')])
             ->from('password/create')
             ->post('password', ['password' => 'updated', 'password_confirmation' => 'updated'])
             ->assertRedirect('/');
    }
}
