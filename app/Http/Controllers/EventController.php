<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Notifications\Admin\UserRedeemedTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class EventController extends Controller
{
    /**
     * EventController constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('index', 'show');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $events = Event::with('tickets')->latest()->unexpired()->limit(6)->get();

        return view('events.index', compact('events'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\Response
     */
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Event  $event
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function redeem(Request $request, Event $event)
    {
        /** @var \App\Models\EventTicket $ticket */;
        if (! $ticket = $event->tickets()->whereNull('redeemed_at')->first()) {
            return redirect()->back()->with('status', 'Los boletos para este evento se encuentran agotados.');
        }

        $this->authorize($ticket);

        $ticket->redeem(['user_id' => $request->user()->id]);

        Notification::route('mail', 'contacto@circuloplussanborns.com')
                    ->notify(new UserRedeemedTicket($ticket));

        return redirect()->back()->with('success', 'El boleto se guardo correctamente en tu cuenta.');
    }
}
