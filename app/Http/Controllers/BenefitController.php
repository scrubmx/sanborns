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
        $featured = Benefit::latest()->take(4)->get();
        $benefits = Benefit::latest()->exclude($featured)->paginate();

        return view('benefits.index', compact('featured', 'benefits'));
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
        return view('benefits.show')->with(compact('benefit'));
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
