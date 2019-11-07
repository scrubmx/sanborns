<?php

namespace App\Http\Controllers;

use App\Notifications\ContactFormSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * ContactController constructor.
     */
    public function __construct()
    {
        $this->middleware('throttle:3,10')->only('store');
    }

    /**
     * Show the form for sending the user contact form.
     *
     * @return \Illuminate\View\View
     */
    public function create() : View
    {
        return view('contact.create');
    }

    /**
     * Dispatch a command to send the contact form information and save a record in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|min:2|max:191',
            'email' => 'required|string|email|max:191',
            'body' => 'required|string|min:10|max:4096',
        ]);

        Notification::route('mail', config('mail.from.address'))->notify(
            new ContactFormSubmitted($request->name, $request->email, $request->body)
        );

        return redirect()
                ->route('contact.create')
                ->with('success', '¡Gracias por ponerte en contacto con nosotros!');
    }
}
