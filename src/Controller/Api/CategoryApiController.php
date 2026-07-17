<?php

namespace App\Controller\Api;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * API REST pour la ressource Category, sécurisée par JWT (voir security.yaml,
 * firewall "api"). Les routes GET sont accessibles à tout utilisateur
 * authentifié (token JWT valide) ; les écritures (POST/PUT/DELETE) sont
 * réservées aux administrateurs.
 */
#[Route('/api/categories')]
class CategoryApiController extends AbstractController
{
    #[Route('', name: 'api_category_index', methods: ['GET'])]
    public function index(CategoryRepository $repository, SerializerInterface $serializer): JsonResponse
    {
        $categories = $repository->findAll();
        $json = $serializer->serialize($categories, 'json', ['groups' => 'category:read']);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/{id}', name: 'api_category_show', methods: ['GET'])]
    public function show(Category $category, SerializerInterface $serializer): JsonResponse
    {
        $json = $serializer->serialize($category, 'json', ['groups' => 'category:read']);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('', name: 'api_category_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, SerializerInterface $serializer): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $data = json_decode($request->getContent(), true);

        if (empty($data['name'])) {
            return new JsonResponse(['error' => 'Le champ "name" est obligatoire.'], Response::HTTP_BAD_REQUEST);
        }

        $category = new Category();
        $category->setName($data['name']);

        $em->persist($category);
        $em->flush();

        $json = $serializer->serialize($category, 'json', ['groups' => 'category:read']);

        return new JsonResponse($json, Response::HTTP_CREATED, [], true);
    }

    #[Route('/{id}', name: 'api_category_update', methods: ['PUT'])]
    public function update(Request $request, Category $category, EntityManagerInterface $em, SerializerInterface $serializer): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $data = json_decode($request->getContent(), true);

        if (empty($data['name'])) {
            return new JsonResponse(['error' => 'Le champ "name" est obligatoire.'], Response::HTTP_BAD_REQUEST);
        }

        $category->setName($data['name']);
        $em->flush();

        $json = $serializer->serialize($category, 'json', ['groups' => 'category:read']);

        return new JsonResponse($json, Response::HTTP_OK, [], true);
    }

    #[Route('/{id}', name: 'api_category_delete', methods: ['DELETE'])]
    public function delete(Category $category, EntityManagerInterface $em): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $em->remove($category);
        $em->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
