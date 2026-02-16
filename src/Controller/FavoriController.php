<?php

namespace App\Controller;

use App\Entity\Favori;
use App\Entity\Poste;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

#[Route('/favori')]
class FavoriController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * Ajouter ou retirer un post des favoris (Membre uniquement)
     */
    #[Route('/toggle/{posteId}', name: 'app_favori_toggle', methods: ['POST'])]
    public function toggle(
        int $posteId,
        SessionInterface $session
    ): JsonResponse {
        // Vérifier que l'utilisateur est connecté et est un membre
        if (!$session->has('user')) {
            return new JsonResponse(['success' => false, 'message' => 'Vous devez être connecté.'], 403);
        }

        $userSession = $session->get('user');
        $userId = $userSession['id'];
        $user = $this->entityManager->getRepository(User::class)->find($userId);

        if (!$user) {
            return new JsonResponse(['success' => false, 'message' => 'Utilisateur non trouvé.'], 404);
        }

        // Vérifier que l'utilisateur est un membre
        $userRole = $userSession['role'] ?? null;
        if ($userRole !== 'membre') {
            return new JsonResponse(['success' => false, 'message' => 'Seuls les membres peuvent ajouter aux favoris.'], 403);
        }

        $poste = $this->entityManager->getRepository(Poste::class)->find($posteId);
        if (!$poste) {
            return new JsonResponse(['success' => false, 'message' => 'Poste non trouvé.'], 404);
        }

        $favoriRepo = $this->entityManager->getRepository(Favori::class);
        $existingFavori = $favoriRepo->findOneByUserAndPoste($user, $poste);

        if ($existingFavori) {
            // Retirer des favoris
            $this->entityManager->remove($existingFavori);
            $this->entityManager->flush();
            return new JsonResponse([
                'success' => true,
                'action' => 'removed',
                'message' => 'Post retiré des favoris.'
            ]);
        } else {
            // Ajouter aux favoris
            $favori = new Favori();
            $favori->setUser($user);
            $favori->setPoste($poste);
            $this->entityManager->persist($favori);
            $this->entityManager->flush();
            return new JsonResponse([
                'success' => true,
                'action' => 'added',
                'message' => 'Post ajouté aux favoris.'
            ]);
        }
    }

    /**
     * Liste des favoris d'un membre
     */
    #[Route('/mes-favoris', name: 'app_favori_index', methods: ['GET'])]
    public function index(
        SessionInterface $session
    ): Response {
        if (!$session->has('user')) {
            $this->addFlash('error', 'Vous devez être connecté pour voir vos favoris.');
            return $this->redirectToRoute('app_poste_index');
        }

        $userSession = $session->get('user');
        $userId = $userSession['id'];
        $user = $this->entityManager->getRepository(User::class)->find($userId);

        if (!$user) {
            $this->addFlash('error', 'Utilisateur non trouvé.');
            return $this->redirectToRoute('app_poste_index');
        }

        $favoriRepo = $this->entityManager->getRepository(Favori::class);
        $favoris = $favoriRepo->findByUser($user);

        return $this->render('favori/index.html.twig', [
            'favoris' => $favoris,
            'user' => $user,
        ]);
    }
}
