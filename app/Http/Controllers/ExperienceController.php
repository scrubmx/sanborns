<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Notifications\Admin\UserRedeemedExperience;
use App\Notifications\ExperienceRedeemed;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ExperienceController extends Controller
{
    /**
     * ExperienceController constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->only('redeem');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $experiences = Experience::published()->latest()->limit(6)->get();

        return view('experiences.index', compact('experiences'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Experience  $experience
     * @return \Illuminate\Http\Response
     */
    public function show(Experience $experience)
    {
        return view('experiences.show', compact('experience'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Models\Experience  $experience
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function redeem(Request $request, Experience $experience)
    {
        $this->authorize($experience);

        $request->user()->experiences()->syncWithoutDetaching($experience);

        if ($experience->stock) {
            $experience->decrement('stock');
        }

        $request->user()->notify(new ExperienceRedeemed($experience));

        Notification::route('mail', 'contacto@circuloplussanborns.com')
            ->notify(new UserRedeemedExperience($experience));

        return redirect()->back()->with('success', 'La experiencia se guardo correctamente en tu cuenta.');
    }

    /**
     * Display the pdf representation of the benefit.
     *
     * @param  \App\Models\Experience  $experience
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function pdf(Request  $request, Experience $experience)
    {
        $this->authorize('download', $experience);

        return PDF::loadView('experiences.pdf', [
            'user' => $request->user(),
            'experience' => $experience,
        ])->stream('benefits.pdf');
    }
}
