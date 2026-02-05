<?php

namespace App\Services\User\Voter;

use App\Entity\Role;
use App\Entity\User;
use App\Services\Role\RoleEnum;
use App\Services\User\DTO\UserCreateDto;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class UserCrudVoter extends Voter
{
    public const GET = 'USER_GET';
    public const CREATE = 'USER_CREATE';
    public const UPDATE = 'USER_UPDATE';
    public const DELETE = 'USER_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return (
            in_array($attribute, [self::GET, self::CREATE, self::UPDATE, self::DELETE])
            && $subject instanceof User
        );
    }

    /**
     * @param string $attribute
     * @param User|UserCreateDto $subject
     * @param TokenInterface $token
     * @return bool
     */
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $tokenUser = $token->getUser();

        if (!$tokenUser instanceof User) {
            return false;
        }

        if ($this->isRoot($tokenUser)) {
            return true;
        }

        if ($this->isSelfUserAction($attribute, $tokenUser, $subject)) {
            return true;
        }

        return false;
    }

    protected function isRoot(User $user): bool
    {
        return array_any($user->getRoles(), function (Role $role) {
            return $role->getRole() === RoleEnum::ROLE_ROOT->name;
        });
    }

    protected function isSelfUserAction(string $attribute, User $tokenUser, User $subject): bool
    {
        return (
            in_array($attribute, [self::GET, self::CREATE, self::UPDATE])
            && $tokenUser->getId() === $subject->getId()
        );
    }
}
