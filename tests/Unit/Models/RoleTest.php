<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use App\Models\Role;
use App\Models\Traits\Sluggable;

class RoleTest extends TestCase
{
    /** @test */
    public function it_is_sluggable()
    {
        $role = new Role;

        $this->assertArrayHasKey(Sluggable::class, class_uses($role));
        $this->assertEquals('slug', $role->saveSlugTo());
        $this->assertEquals('name', $role->buildSlugFrom());
    }
}
