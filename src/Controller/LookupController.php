<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use App\Repository\ArticleRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;


class LookupController extends AbstractController
{
    #[Route('/lookup', name: 'app_lookup')]
    public function index(Request $request, ArticleRepository $articleRepositry ): Response
    {
        $search = $request->query->get('search');
        $articles = $articleRepositry->findBySearch($search);

        return $this->render('lookup/index.html.twig', [
            'controller_name' => 'LookupController',
            'articles' => $articles
        ]);
    }
}
