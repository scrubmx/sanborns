<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ErrorController extends Controller
{
    /**
     * Display the specified resource.
     *
     * @param  int  $code
     * @return \Illuminate\View\View
     */
    public function show($code) : View
    {
        if (view()->exists("errors.$code")) {
            return view("errors.$code");
        }

        return view('errors.404');
    }
}
