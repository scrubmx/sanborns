<?php

namespace Tests\Unit\Listeners;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Auth\Events\Login;
use App\Listeners\UpdateLoginTimestamps;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UpdateLoginTimestampsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function updates_first_and_last_login_timestamps()
    {
        Carbon::setTestNow('now');

        $user = factory(User::class)->create(['first_login' => null, 'last_login' => null]);

        $guard = config('auth.defaults.guard');

        (new UpdateLoginTimestamps)->handle(
            new Login($guard, $user, $remember = false)
        );

        tap($user->fresh(), function ($user) {
            $this->assertEquals(Carbon::getTestNow()->timestamp, $user->first_login->timestamp);
            $this->assertEquals(Carbon::getTestNow()->timestamp, $user->last_login->timestamp);
        });
    }
}
