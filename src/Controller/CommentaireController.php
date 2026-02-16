<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Entity\Poste;
use App\Entity\User;
use App\Form\CommentaireType;
use App\Repository\CommentaireRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

#[Route('/commentaire')]
class CommentaireController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * Créer un nouveau commentaire (Membre uniquement)
     */
    #[Route('/new/{posteId}', name: 'app_commentaire_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        int $posteId,
        SessionInterface $session
    ): Response {
        // Vérifier que l'utilisateur est connecté et est un membre
        if (!$session->has('user')) {
            $this->addFlash('error', 'Vous devez être connecté pour commenter.');
            return $this->redirectToRoute('app_poste_show', ['id' => $posteId]);
        }

        $userSession = $session->get('user');
        $userId = $userSession['id'];
        $user = $this->entityManager->getRepository(User::class)->find($userId);

        if (!$user) {
            $this->addFlash('error', 'Utilisateur non trouvé.');
            return $this->redirectToRoute('app_poste_index');
        }

        $poste = $this->entityManager->getRepository(Poste::class)->find($posteId);
        if (!$poste) {
            throw $this->createNotFoundException('Poste non trouvé.');
        }

        $commentaire = new Commentaire();
        $commentaire->setPoste($poste);
        $commentaire->setAuteur($user);
        $commentaire->setDateCommentaire(new \DateTime());
        $commentaire->setHeureCommentaire(new \DateTime());

        $form = $this->createForm(CommentaireType::class, $commentaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($commentaire);
            $this->entityManager->flush();

            $this->addFlash('success', 'Commentaire ajouté avec succès.');
            return $this->redirectToRoute('app_poste_show', ['id' => $posteId]);
        }

        return $this->render('commentaire/new.html.twig', [
            'form' => $form->createView(),
            'poste' => $poste,
        ]);
    }

    /**
     * Modifier un commentaire (Membre - propriétaire uniquement)
     */
    #[Route('/{id}/edit', name: 'app_commentaire_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Commentaire $commentaire,
        SessionInterface $session
    ): Response {
        if (!$session->has('user')) {
            $this->addFlash('error', 'Vous devez être connecté pour modifier un commentaire.');
            return $this->redirectToRoute('app_poste_show', ['id' => $commentaire->getPoste()->getId()]);
        }

        $userSession = $session->get('user');
        $userId = $userSession['id'];
        $user = $this->entityManager->getRepository(User::class)->find($userId);

        // Auteur ou admin peuvent modifier
        $isAdmin = ($userSession['role'] ?? null) === 'admin';
        if ($commentaire->getAuteur() !== $user && !$isAdmin) {
            $this->addFlash('error', 'Vous n\'avez pas les permissions nécessaires pour modifier ce commentaire.');
            return $this->redirectToRoute('app_poste_show', ['id' => $commentaire->getPoste()->getId()]);
        }

        $form = $this->createForm(CommentaireType::class, $commentaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            $this->addFlash('success', 'Commentaire modifié avec succès.');
            return $this->redirectToRoute('app_poste_show', ['id' => $commentaire->getPoste()->getId()]);
        }

        return $this->render('commentaire/edit.html.twig', [
            'commentaire' => $commentaire,
            'form' => $form->createView(),
        ]);
    }

    /**
     * Supprimer un commentaire (Membre - propriétaire uniquement)
     */
    #[Route('/{id}', name: 'app_commentaire_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Commentaire $commentaire,
        SessionInterface $session
    ): Response {
        if (!$session->has('user')) {
            $this->addFlash('error', 'Vous devez être connecté pour supprimer un commentaire.');
            return $this->redirectToRoute('app_poste_show', ['id' => $commentaire->getPoste()->getId()]);
        }

        $userSession = $session->get('user');
        $userId = $userSession['id'];
        $user = $this->entityManager->getRepository(User::class)->find($userId);

        // Auteur ou admin peuvent supprimer
        $isAdmin = ($userSession['role'] ?? null) === 'admin';
        if ($commentaire->getAuteur() !== $user && !$isAdmin) {
            $this->addFlash('error', 'Vous n\'avez pas les permissions nécessaires pour supprimer ce commentaire.');
            return $this->redirectToRoute('app_poste_show', ['id' => $commentaire->getPoste()->getId()]);
        }

        $posteId = $commentaire->getPoste()->getId();

        if ($this->isCsrfTokenValid('delete'.$commentaire->getId(), $request->request->get('_token'))) {
            $commentaire->Supprimer();
            $this->entityManager->flush();

            $this->addFlash('success', 'Commentaire supprimé avec succès.');
        }

        return $this->redirectToRoute('app_poste_show', ['id' => $posteId]);
    }
}
