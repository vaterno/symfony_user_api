<?php

namespace App\Services\Role;

enum RoleEnum: string
{
    case ROLE_ROOT = 'root';
    case ROLE_USER = 'user';

    public static function getRolesAlias(): array
    {
        return array_map(function ($value) {
            return $value->name;
        }, static::cases());
    }
}
