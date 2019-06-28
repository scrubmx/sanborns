<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\{ Page, Faq };

class PageController extends Controller
{
    /**
     * Display the privacy policy page.
     *
     * @return \Illuminate\View\View
     */
    public function privacy() : View
    {
        $privacy = Page::whereSlug('aviso-de-privacidad')->first();

        return view('pages.partials.privacy', compact('privacy'));
    }

    /**
     * Display the terms policy page.
     *
     * @return \Illuminate\View\View
     */
    public function term() : View
    {
        $term = Page::whereSlug('terminos-y-condiciones')->first();

        return view('pages.partials.terms', compact('term'));
    }

    /**
     * Display the faqs page.
     *
     * @return \Illuminate\View\View
     */
    public function faq() : View
    {
        $faqs = Faq::get();

        return view('pages.faq', compact('faqs'));
    }
}
