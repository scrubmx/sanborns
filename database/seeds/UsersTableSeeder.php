<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
        $roles = Role::whereIn('slug', [Role::ADMIN, Role::DEVELOPER])->get();

        foreach ($this->users as $data) {
            User::firstOrCreate($data, [
                'state' => 'DF',
                'gender' => 'male',
                'provisional_password' => 'password',
                'password' => Hash::make('password'),
            ])->roles()->sync($roles);
        }
    }
}
