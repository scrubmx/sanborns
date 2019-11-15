<?php

namespace App\Http\Controllers;

use App\Models\Trivia;
use App\Models\TriviaAnswer;
use Illuminate\Http\Request;

class TriviaController extends Controller
{
    /**
     * TriviaController constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->only('answer');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $trivias = Trivia::published()->latest()->get();

        return view('trivias.index', compact('trivias'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Trivia  $trivia
     * @return \Illuminate\Http\Response
     */
    public function show(Trivia $trivia)
    {
        return view('trivias.show', compact('trivia'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Trivia  $trivia
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function answer(Request $request, Trivia $trivia)
    {
        $this->authorize($trivia);

        $this->validate($request, ['questions' => 'required|array'], [
            'questions.required' => 'Debes contestar todas las preguntas',
        ]);

        $request->user()->trivias()->attach($trivia, [
            'score' => TriviaAnswer::whereIn('id', array_values($request->questions))->sum('correct'),
        ]);

        return redirect()->back()->with('success', 'Se guardaron tus respuestas correctamente.');
    }
}
