<?php

namespace App\Tests\Entity;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function testEveryUserAlwaysHasRoleUserEvenIfNotSet(): void
    {
        $user = new User();
        $user->setRoles([]);

        $this->assertContains('ROLE_USER', $user->getRoles());
    }

    public function testAnAdminKeepsBothRoles(): void
    {
        $user = new User();
        $user->setRoles(['ROLE_ADMIN']);

        $roles = $user->getRoles();

        $this->assertContains('ROLE_ADMIN', $roles);
        $this->assertContains('ROLE_USER', $roles);
    }

    public function testToStringDisplaysThePseudoNotTheEmail(): void
    {
        $user = new User();
        $user->setEmail('jean@example.com');
        $user->setPseudo('Jean');

        // Important pour la vie privée : on ne doit jamais afficher l'email
        // publiquement (voir __toString, utilisé par ex. dans les listes admin).
        $this->assertSame('Jean', (string) $user);
        $this->assertStringNotContainsString('@example.com', (string) $user);
    }
}
