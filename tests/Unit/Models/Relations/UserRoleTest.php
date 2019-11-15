<?php

namespace Tests\Unit\Models\Relations;

use App\Models\Relations\UserRole;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    /** @test */
    public function it_uses_a_custom_table_name()
    {
        $this->assertEquals('user_role', (new UserRole)->getTable());
    }

    /** @test */
    public function it_casts_the_user_id_as_an_integer()
    {
        $role = (new UserRole)->setAttribute('user_id', '123');

        $this->assertSame(123, $role->user_id);
    }

    /** @test */
    public function it_casts_the_role_id_as_an_integer()
    {
        $role = (new UserRole)->setAttribute('role_id', '456');

        $this->assertSame(456, $role->role_id);
    }
}
