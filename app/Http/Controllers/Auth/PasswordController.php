<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\RedirectsUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    use RedirectsUsers;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * SetPasswordController constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the form for creating a new password.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.passwords.create');
    }

    /**
     * Remove provisional password and save provided one.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $input = $this->validate($request, ['password' => 'required|string|min:8|confirmed']);

        $request->user()->update([
            'password' => Hash::make($input['password']),
            'provisional_password' => null,
        ]);

        return redirect()
            ->intended($this->redirectPath())
            ->with('success', 'Tu contraseña se actualizo correctamente');
    }
}
