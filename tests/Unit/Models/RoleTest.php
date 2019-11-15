<?php

namespace Tests\Unit\Models;

use App\Models\Role;
use Tests\TestCase;

class RoleTest extends TestCase
{
    /** @test */
    public function it_uses_the_sluggable_trait()
    {
        $role = new Role;

        $this->assertArrayHasKey(\App\Models\Traits\Sluggable::class, class_uses($role));
        $this->assertEquals('slug', $role->saveSlugTo());
        $this->assertEquals('name', $role->buildSlugFrom());
    }

    /** @test */
    public function it_has_fillable_properties()
    {
        $role = new Role;

        $this->assertEquals($role->getFillable(), ['name']);
    }

    /** @test */
    public function it_has_constants_for_the_admin_role_name()
    {
        $this->assertEquals('administrator', Role::ADMIN);
    }
}
