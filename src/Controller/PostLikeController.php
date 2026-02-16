<?php

namespace App\Controller;

use App\Entity\PostLike;
use App\Entity\Poste;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

#[Route('/post-like')]
class PostLikeController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * Like ou Dislike un post (Membre uniquement)
     */
    #[Route('/{posteId}/{action}', name: 'app_post_like', methods: ['POST'])]
    public function like(
        int $posteId,
        string $action,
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
            return new JsonResponse(['success' => false, 'message' => 'Seuls les membres peuvent liker/disliker.'], 403);
        }

        $poste = $this->entityManager->getRepository(Poste::class)->find($posteId);
        if (!$poste) {
            return new JsonResponse(['success' => false, 'message' => 'Poste non trouvé.'], 404);
        }

        $postLikeRepo = $this->entityManager->getRepository(PostLike::class);
        $existingLike = $postLikeRepo->findOneByUserAndPoste($user, $poste);

        $isLike = ($action === 'like');

        if ($existingLike) {
            // Si l'utilisateur clique sur le même bouton, on supprime le like/dislike
            if ($existingLike->isLike() === $isLike) {
                $this->entityManager->remove($existingLike);
                $this->entityManager->flush();
                $this->entityManager->refresh($poste);
                return new JsonResponse([
                    'success' => true,
                    'action' => 'removed',
                    'likes' => $poste->getLikesCount(),
                    'dislikes' => $poste->getDislikesCount()
                ]);
            } else {
                // Sinon, on change le type (like -> dislike ou vice versa)
                $existingLike->setIsLike($isLike);
            }
        } else {
            // Créer un nouveau like/dislike et l'enregistrer en base
            $newLike = new PostLike();
            $newLike->setUser($user);
            $newLike->setPoste($poste);
            $newLike->setIsLike($isLike);
            $poste->addLike($newLike);
            $this->entityManager->persist($newLike);
        }

        $this->entityManager->flush();
        
        // Recharger le poste pour obtenir les compteurs à jour
        $this->entityManager->refresh($poste);

        return new JsonResponse([
            'success' => true,
            'action' => $isLike ? 'liked' : 'disliked',
            'likes' => $poste->getLikesCount(),
            'dislikes' => $poste->getDislikesCount()
        ]);
    }
}
