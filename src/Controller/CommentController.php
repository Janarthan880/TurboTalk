<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Form\Comment1Type;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use DateTimeImmutable;
use App\Entity\Article; 
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/article/{id}/comment')]
class CommentController extends AbstractController
{


    #[Route('/new', name: 'app_comment_new', methods: ['GET', 'POST'])]
    public function new(Request $request, Article $article, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $comment = new Comment();
        $comment->setCreatedAt(new DateTimeImmutable());
        $comment->setUser($this->getUser());
        $comment->setArticle($article);
        $form = $this->createForm(Comment1Type::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($comment);
            $entityManager->flush();

            return $this->redirectToRoute('app_article_show', [
                'id' => $article->getID()
            ], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('comment/new.html.twig', [
            'comment' => $comment,
            'form' => $form,
        ]);
    }

    // Suppression réservée à l'auteur du commentaire ou à un admin.
    // On récupère le commentaire "à la main" (pas de ParamConverter) car le
    // paramètre {id} de la route est déjà pris par l'article dans le préfixe.
    #[Route('/{commentId}/delete', name: 'app_comment_delete', methods: ['POST'])]
    public function delete(Request $request, int $id, int $commentId, CommentRepository $commentRepository, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        $comment = $commentRepository->find($commentId);

        if (!$comment) {
            throw $this->createNotFoundException('Commentaire introuvable.');
        }

        if ($comment->getUser() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Tu ne peux supprimer que tes propres commentaires.');
        }

        if ($this->isCsrfTokenValid('delete_comment'.$comment->getId(), $request->request->get('_token'))) {
            $entityManager->remove($comment);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_article_show', ['id' => $id], Response::HTTP_SEE_OTHER);
    }

}
