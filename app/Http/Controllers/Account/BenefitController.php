<?php

namespace App\Http\Controllers\Account;

use App\Models\Benefit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BenefitController extends Controller
{
    /**
     * BenefitController constructor.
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
        $benefits = $request->user()->benefits()->get();

        return view('account.benefits', compact('benefits'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Benefit  $benefit
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(Request $request, Benefit $benefit)
    {
        $this->authorize($benefit);

        $request->user()->benefits()->updateExistingPivot($benefit->id, ['deleted_at' => now()]);

        return redirect()->back()->with('success', 'Se elimino el beneficio correctamente.');
    }
}
