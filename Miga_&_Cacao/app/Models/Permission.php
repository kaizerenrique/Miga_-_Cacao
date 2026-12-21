<?php

namespace App\Models;

use App\Support\AdminPermissions;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    public function __construct(array $attributes = [])
    {
        $attributes['guard_name'] ??= AdminPermissions::GUARD;

        parent::__construct($attributes);
    }
}
