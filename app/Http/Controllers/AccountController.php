<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    /**
     * AccountController constructor.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function edit(Request $request)
    {
        $this->authorize($user = $request->user());

        return view('account.edit')->with(compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Validation\ValidationException
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(Request $request)
    {
        $this->authorize($user = $request->user());

        $input = $this->validate($request, [
            'name' => 'required|string|max:191',
            'email' => 'required|string|email',
            'phone' => 'sometimes|string|phone',
        ]);

        $user->update($input);

        return redirect()->back()->with('success', 'Tu cuenta se actualizo correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function cancel(Request $request)
    {
        /** @var \App\Models\Subscription $subscription
        $subscription = optional($request->user())->subscription;

        abort_if(is_null($subscription), 404);

        $this->authorize('cancel', $subscription);

        $subscription->cancel();

        return redirect()->back()->with('success', 'Tu suscripción se cancelo correctamente.');
         */
    }
}
