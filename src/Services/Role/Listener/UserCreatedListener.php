<?php

namespace App\Services\Role\Listener;

use App\Services\Role\RoleEnum;
use Doctrine\ORM\EntityManagerInterface;
use App\Services\User\Event\UserCreatedEvent;
use App\Services\Role\Repository\RoleRepository;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: UserCreatedEvent::NAME, method: 'addDefaultRoleToUser')]
class UserCreatedListener
{
    public function __construct(
        protected RoleRepository $roleRepository,
        protected EntityManagerInterface $em,
    ) {
    }

    public function addDefaultRoleToUser(UserCreatedEvent $event): void
    {
        $user = $event->getUser();
        $role = $this->roleRepository->findOneBy(['role' => RoleEnum::ROLE_USER->name]);

        $user->addRole($role);

        $this->em->flush();
    }
}
