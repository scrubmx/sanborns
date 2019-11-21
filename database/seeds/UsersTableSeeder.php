<?php

use App\Models\Plan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersTableSeeder extends Seeder
{
    /**
     * The array of users to create.
     *
     * @var array
     */
    protected $users = [
        ['name' => 'Jorge González', 'email' => 'jgonzalez@datacreativa.rocks'],
        ['name' => 'Carlos Rosenblum', 'email' => 'rosenblum@datacreativa.rocks'],
        ['name' => 'Carlos Hernández', 'email' => 'chernandez@datacreativa.rocks'],
        ['name' => 'Pablo González', 'email' => 'pgonzalez@datacreativa.rocks'],
        ['name' => 'Julio Martinez', 'email' => 'juliomartinez@thehiveteam.com'],
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $plan = Plan::findOrFail('monthly');
        $roles = Role::whereIn('slug', [Role::ADMIN, Role::DEVELOPER])->get();

        foreach ($this->users as $data) {
            /** @var \App\Models\User $user */
            $user = User::firstOrCreate($data, ['password' => Hash::make('password')]);

            $user->roles()->sync($roles);

            $user->subscription()->create([
                'id' => 'sub_'.Str::random(18),
                'plan_id' => $plan->id,
                'started_at' => now(),
                'paid_at' => now(),
                'paid_until' => now()->addMonthWithOverflow(),
            ]);
        }
    }
}
