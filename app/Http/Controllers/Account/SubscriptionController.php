<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * SubscriptionController constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the form to edit the subscription.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        $subscription = $request->user()->subscription()->with('plan')->first();

        return view('account.subscription')->with(compact('subscription'));
    }

    /**
     * Cancel a user subscription.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function cancel(Request $request)
    {
        /** @var \App\Models\Subscription $subscription */
        $this->authorize($subscription = $request->user()->subscription);

        $subscription->cancel();

        return redirect()->back()->with('success', 'Se cancelo tu suscripción correctamente.');
    }
}
