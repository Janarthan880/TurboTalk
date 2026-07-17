<?php

namespace App\Tests\Controller\Api;

use App\Entity\Category;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class CategoryApiControllerTest extends WebTestCase
{
    public function testAccessingApiWithoutTokenIsRejected(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/categories');

        $this->assertResponseStatusCodeSame(401);
    }

    public function testLoginThenListCategories(): void
    {
        $client = static::createClient();
        $container = static::getContainer();
        $em = $container->get('doctrine')->getManager();
        $hasher = $container->get(UserPasswordHasherInterface::class);

        // Nettoyage défensif : si un run précédent a planté avant sa propre
        // suppression, on ne veut pas hériter d'un compte déjà existant.
        $leftover = $em->getRepository(User::class)->findOneBy(['email' => 'api-test-user@turbotalk.test']);
        if ($leftover) {
            $em->remove($leftover);
            $em->flush();
        }

        $user = new User();
        $user->setEmail('api-test-user@turbotalk.test');
        $user->setPseudo('api_test_user');
        $user->setRoles([]);
        $user->setIsVerified(true);
        $user->setPassword($hasher->hashPassword($user, 'password123'));
        $em->persist($user);

        $category = new Category();
        $category->setName('Catégorie de test API');
        $leftoverCategory = $em->getRepository(Category::class)->findOneBy(['name' => 'Catégorie de test API']);
        if ($leftoverCategory) {
            $em->remove($leftoverCategory);
            $em->flush();
        }
        $em->persist($category);

        $em->flush();

        // Étape 1 : récupération du token via email/mot de passe
        $client->request('POST', '/api/login_check', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'email' => 'api-test-user@turbotalk.test',
            'password' => 'password123',
        ]));

        $this->assertResponseIsSuccessful();
        $data = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('token', $data);

        // Étape 2 : utilisation du token pour accéder à une route protégée
        $client->request('GET', '/api/categories', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$data['token'],
        ]);

        $this->assertResponseIsSuccessful();
        $categories = json_decode($client->getResponse()->getContent(), true);
        $this->assertIsArray($categories);

        // Nettoyage : le kernel a été redémarré entre les requêtes HTTP
        // simulées ci-dessus, donc les anciennes références $user/$category
        // sont "détachées" — on récupère un EntityManager frais et on
        // re-cherche les lignes à supprimer par leurs attributs.
        $em = static::getContainer()->get('doctrine')->getManager();
        $em->remove($em->getRepository(Category::class)->findOneBy(['name' => 'Catégorie de test API']));
        $em->remove($em->getRepository(User::class)->findOneBy(['email' => 'api-test-user@turbotalk.test']));
        $em->flush();
    }

    public function testRegularUserCannotCreateCategory(): void
    {
        $client = static::createClient();
        $container = static::getContainer();
        $em = $container->get('doctrine')->getManager();
        $hasher = $container->get(UserPasswordHasherInterface::class);

        $leftover = $em->getRepository(User::class)->findOneBy(['email' => 'api-test-user2@turbotalk.test']);
        if ($leftover) {
            $em->remove($leftover);
            $em->flush();
        }

        $user = new User();
        $user->setEmail('api-test-user2@turbotalk.test');
        $user->setPseudo('api_test_user2');
        $user->setRoles([]); // simple utilisateur, pas admin
        $user->setIsVerified(true);
        $user->setPassword($hasher->hashPassword($user, 'password123'));
        $em->persist($user);
        $em->flush();

        $client->request('POST', '/api/login_check', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'email' => 'api-test-user2@turbotalk.test',
            'password' => 'password123',
        ]));
        $data = json_decode($client->getResponse()->getContent(), true);

        // Un utilisateur normal ne doit pas pouvoir créer de catégorie
        $client->request('POST', '/api/categories', [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer '.$data['token'],
            'CONTENT_TYPE' => 'application/json',
        ], json_encode(['name' => 'Nouvelle catégorie']));

        $this->assertResponseStatusCodeSame(403);

        $em = static::getContainer()->get('doctrine')->getManager();
        $em->remove($em->getRepository(User::class)->findOneBy(['email' => 'api-test-user2@turbotalk.test']));
        $em->flush();
    }
}