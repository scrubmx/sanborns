<?php

namespace App\Http\Controllers;

use App\Models\Benefit;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;

class BenefitController extends Controller
{
    /**
     * BenefitController constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('index', 'show');
    }

    /**
     * Display a listing of benefits.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $benefits = Benefit::with('alliance')->published()->latest()->get();

        return view('benefits.index', compact('benefits'));
    }

    /**
     * Display the specified benefit.
     *
     * @param  \App\Models\Benefit  $benefit
     * @return \Illuminate\View\View
     * @throws \Exception
     */
    public function show(Benefit $benefit)
    {
        $related = Benefit::with('alliance')->published()->exclude($benefit)->latest()->limit(6)->get();

        return view('benefits.show')->with(compact('benefit', 'related'));
    }

    /**
     * Link a new benefit to the auth user account.
     *
     * @param  \App\Models\Benefit  $benefit
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function redeem(Request $request, Benefit $benefit)
    {
        $this->authorize($benefit);

        $request->user()->benefits()->syncWithoutDetaching($benefit);

        return redirect()->back()->with('success', 'El beneficio se guardo correctamente en tu cuenta.');
    }

    /**
     * Display the pdf representation of the benefit.
     *
     * @param  \App\Models\Benefit  $benefit
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function pdf(Request  $request, Benefit $benefit)
    {
        $this->authorize('download', $benefit);

        return PDF::loadView('benefits.pdf', [
            'user' => $request->user(),
            'benefit' => $benefit,
        ])->stream('benefits.pdf');
    }
}
