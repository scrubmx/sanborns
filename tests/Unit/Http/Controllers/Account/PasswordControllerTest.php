<?php

namespace Tests\Unit\Http\Controllers\Account;

use App\Http\Controllers\Account\PasswordController;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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
    public function update_updates_the_user_account_password()
    {
        $subscription = factory(Subscription::class)->states('active')->create();

        $this->actingAs($subscription->user)
            ->from(route('account'))
            ->patch(route('account.password.update'), [
                'password' => 'password',
                'new_password' => 'different',
                'new_password_confirmation' => 'different',
            ])
            ->assertRedirect(route('account'))
            ->assertSessionHas('success', 'La contraseña se actualizo correctamente.');

        $this->assertTrue(Hash::check('different', $subscription->user->fresh()->password));
    }
}
