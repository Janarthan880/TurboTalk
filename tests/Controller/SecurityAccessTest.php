<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Ces tests démarrent une vraie petite version de l'appli (le "kernel" Symfony)
 * et simulent un navigateur, mais sans jamais se connecter : ils vérifient que
 * les zones réservées sont bien fermées à un visiteur non connecté.
 */
class SecurityAccessTest extends WebTestCase
{
    public function testAnonymousUserIsRedirectedToLoginOnAdminArticles(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin/article/');

        $this->assertResponseRedirects('/login');
    }

    public function testAnonymousUserIsRedirectedToLoginOnAdminUsers(): void
    {
        $client = static::createClient();
        $client->request('GET', '/admin/user/');

        $this->assertResponseRedirects('/login');
    }

    public function testAnonymousUserIsRedirectedToLoginOnProfile(): void
    {
        $client = static::createClient();
        $client->request('GET', '/profile');

        $this->assertResponseRedirects('/login');
    }

    public function testLoginPageIsPubliclyAccessibleAndHasForgotPasswordLink(): void
    {
        $client = static::createClient();
        $client->request('GET', '/login');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('a[href="/reset-password"]');
    }

    public function testHomePageIsPubliclyAccessible(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');

        $this->assertResponseIsSuccessful();
    }
}
