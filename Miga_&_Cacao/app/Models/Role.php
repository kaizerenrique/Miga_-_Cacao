<?php

namespace App\Models;

use App\Support\AdminPermissions;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    public function __construct(array $attributes = [])
    {
        $attributes['guard_name'] ??= AdminPermissions::GUARD;

        parent::__construct($attributes);
    }
}
