<?php

namespace Tests\Unit\Http\Middleware;

use App\Http\Middleware\VerifyCsrfToken;
use Tests\TestCase;

class VerifyCsrfTokenTest extends TestCase
{
    /** @test */
    public function it_excludes_the_webhook_urls()
    {
        $this->assertContains('webhook/*', resolve(VerifyCsrfTokenHelper::class)->getExcluded());
    }
}

class VerifyCsrfTokenHelper extends VerifyCsrfToken
{
    /**
     * Get the URIs that should be excluded from CSRF verification.
     *
     * @return array
     */
    public function getExcluded() : array
    {
        return $this->except;
    }
}
