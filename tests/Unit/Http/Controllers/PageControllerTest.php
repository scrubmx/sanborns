<?php

namespace Tests\Unit\Http\Controllers;

use Tests\TestCase;

class PageControllerTest extends TestCase
{
    /** @test */
    public function it_displays_the_faq_page()
    {
        $this->get(route('pages.faq'))
             ->assertSuccessful()
             ->assertViewIs('pages.faq')
             ->assertSeeText('Preguntas frecuentes')
             ->assertSessionHasNoErrors();
    }

    /** @test */
    public function it_displays_the_privacy_policy_page()
    {
        $this->get(route('pages.privacy'))
              ->assertSuccessful()
              ->assertViewIs('pages.privacy')
              ->assertSeeText('Aviso de privacidad')
              ->assertSessionHasNoErrors();
    }

    /** @test */
    public function it_displays_the_terms_and_conditions_page()
    {
        $this->get(route('pages.terms'))
             ->assertSuccessful()
             ->assertViewIs('pages.terms')
             ->assertSeeText('Términos y condiciones')
             ->assertSessionHasNoErrors();
    }
}
