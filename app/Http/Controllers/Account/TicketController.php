<?php

namespace App\Http\Controllers\Account;

use App\Models\Benefit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TicketController extends Controller
{
    /**
     * TicketController constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $tickets = $request->user()->tickets()->get();

        return view('account.tickets', compact('tickets'));
    }
}
