<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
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
        abort_unless(view()->exists("errors.$code"), Response::HTTP_NOT_FOUND);

        return view("errors.$code");
    }
}
