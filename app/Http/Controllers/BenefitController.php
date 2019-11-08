<?php

namespace App\Http\Controllers;

use App\Models\Benefit;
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // $featured = Benefit::latest()->featured()->take(4)->get();
        $benefits = Benefit::with('alliance')->published()->latest()->paginate();

        return view('benefits.index', compact('benefits'));
    }

    /**
     * Display the specified resource.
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
     * Sync a benefit with the request user.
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

        return redirect()->back()->with('success', 'El beneficio se guardo correctamente en tu cuenta');
    }
}
