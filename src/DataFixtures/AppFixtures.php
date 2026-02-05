<?php

namespace App\DataFixtures;

use App\Services\ApiToken\Factory\ApiTokenFactory;
use App\Services\Role\Factory\RoleFactory;
use App\Services\Role\RoleEnum;
use App\Services\User\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $roles = [
            RoleEnum::ROLE_ROOT->name => RoleFactory::createOne([
                'name' => RoleEnum::ROLE_ROOT->value,
                'role' => RoleEnum::ROLE_ROOT->name,
            ]),
            RoleEnum::ROLE_USER->name => RoleFactory::createOne([
                'name' => RoleEnum::ROLE_USER->value,
                'role' => RoleEnum::ROLE_USER->name,
            ]),
        ];

        $users = [
            ['login' => 'user1', 'role' => RoleEnum::ROLE_ROOT],
            ['login' => 'user2', 'role' => RoleEnum::ROLE_ROOT],
            ['login' => 'user3', 'role' => RoleEnum::ROLE_ROOT],
            ['login' => 'user4', 'role' => RoleEnum::ROLE_ROOT],
            ['login' => 'user5', 'role' => RoleEnum::ROLE_ROOT],

            ['login' => 'user6', 'role' => RoleEnum::ROLE_USER],
            ['login' => 'user7', 'role' => RoleEnum::ROLE_USER],
            ['login' => 'user8', 'role' => RoleEnum::ROLE_USER],
            ['login' => 'user9', 'role' => RoleEnum::ROLE_USER],
            ['login' => 'user10', 'role' => RoleEnum::ROLE_USER],
        ];

        foreach ($users as $userData) {
            $user = UserFactory::createOne([
                'login' => $userData['login'],
                'roles' => [$roles[$userData['role']->name]],
            ]);

            ApiTokenFactory::createOne([
                'user' => $user,
            ]);
        }
    }
}
