<?php

namespace ModelRelationsL1333;

use App\User;
use function PHPStan\Testing\assertType;

function test(User $user): void
{
    $roles = $user->roles()->getResults();

    assertType('App\Role', $user->roles()->createQuietly());
    assertType('array<int, App\Role>', $user->roles()->createManyQuietly($roles));
}
