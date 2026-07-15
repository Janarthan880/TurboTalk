<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\User;
use App\Form\Article1Type;
use App\Repository\ArticleRepository;
use App\Service\LikeService; // ✅ nécessaire pour les likes
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

// 👇 Imports ajoutés (minimaux) pour l'action like
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route('/article')]
class ArticleController extends AbstractController
{
    // Doit rester déclarée avant '/{id}' pour que Symfony ne confonde pas
    // "new" avec un identifiant d'article.
    #[Route('/new', name: 'app_article_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        // Symfony 5.4 : pas d'attribut #[IsGranted] natif (ça, c'est Symfony 6.2+).
        // On fait donc le contrôle explicitement ici : si non connecté, Symfony
        // redirige automatiquement vers /login grâce à l'AccessDeniedException.
        $this->denyAccessUnlessGranted('ROLE_USER');

        $article = new Article();

        $form = $this->createForm(Article1Type::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var User $user */
            $user = $this->getUser();
            $article->setUser($user);

            $em->persist($article);
            $em->flush();

            $this->addFlash('success', 'Ton article a bien été publié.');

            return $this->redirectToRoute('app_article_show', ['id' => $article->getId()]);
        }

        return $this->render('article/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_article_show', methods: ['GET'])]
    public function show(Article $article, LikeService $likes): Response
    {
        // commentaires (ton code existant)
        $comments = $article->getComments();

        // likes (NoSQL Redis)
        $user  = $this->getUser();
        $liked = $user ? $likes->hasLiked($article->getId(), $user->getId()) : false;
        $count = $likes->count($article->getId());

        return $this->render('article/show.html.twig', [
            'article'   => $article,
            'comments'  => $comments,
            'liked'     => $liked,
            'likeCount' => $count,
        ]);
    }

    // ✅ AJOUT MINIMAL : route POST pour toggler le like (aucun impact sur le reste)
    #[Route('/{id}/like', name: 'app_article_like', methods: ['POST'])]
    public function like(Request $request, Article $article, LikeService $likes): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        // (optionnel) CSRF si tu postes depuis un <form>
        $token = $request->request->get('_token');
        if ($token !== null && !$this->isCsrfTokenValid('like'.$article->getId(), $token)) {
            return new Response('Invalid CSRF token', 400);
        }

        $user = $this->getUser();
        $res  = $likes->toggleLike($article->getId(), $user->getId());

        // Si AJAX → renvoyer JSON, sinon on recharge la page
        if ($request->isXmlHttpRequest()) {
            return new JsonResponse(['liked' => $res['liked'], 'count' => $res['count']]);
        }

        return $this->redirectToRoute('app_article_show', ['id' => $article->getId()]);
    }

    // Suppression réservée à l'auteur de l'article ou à un admin.
    #[Route('/{id}/delete', name: 'app_article_delete', methods: ['POST'])]
    public function delete(Request $request, Article $article, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        if ($article->getUser() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Tu ne peux supprimer que tes propres articles.');
        }

        if ($this->isCsrfTokenValid('delete_article'.$article->getId(), $request->request->get('_token'))) {
            $em->remove($article);
            $em->flush();
        }

        return $this->redirectToRoute('app_home');
    }
}
