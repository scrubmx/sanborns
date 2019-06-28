<?php

namespace Tests\Unit\Http\Controllers;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PagesControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_displays_the_privacy_policy_page()
    {
        $this->get('/aviso-de-privacidad')
             ->assertSuccessful()
             ->assertViewIs('pages.partials.privacy')
             ->assertSeeText('Avisos de privacidad');
    }

    /** @test */
    public function it_displays_the_terms_and_conditions_page()
    {
        $this->get('/terminos-y-condiciones')
             ->assertSuccessful()
             ->assertViewIs('pages.partials.terms')
             ->assertSeeText('Términos y condiciones');
    }

    /** @test */
    public function it_displays_the_faq_page()
    {
        $this->get('/preguntas-frecuentes')
             ->assertSuccessful()
             ->assertViewIs('pages.faq')
             ->assertSeeText('Preguntas frecuentes');
    }
}
