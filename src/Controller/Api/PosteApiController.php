<?php

namespace App\Controller\Api;

use App\Entity\Etats;
use App\Entity\Poste;
use App\Repository\PosteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Annotation\Route;

/**
 * API REST publique pour les posts
 * GET /api/posts - Liste des posts actifs (paginée)
 * GET /api/posts/{id} - Détail d'un post
 */
#[Route('/api/posts')]
class PosteApiController extends AbstractController
{
    public function __construct(
        private readonly PosteRepository $posteRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly RequestStack $requestStack,
    ) {
    }

    /**
     * Liste des posts actifs (JSON)
     * GET /api/posts?page=1&limit=10
     */
    #[Route('', name: 'app_api_posts_list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query->get('page', 1));
        $limit = min(50, max(1, (int) $request->query->get('limit', 10)));
        $offset = ($page - 1) * $limit;

        $qb = $this->posteRepository->createQueryBuilder('p')
            ->andWhere('p.statut = :statut')
            ->setParameter('statut', Etats::ACTIF)
            ->andWhere('p.datePublication <= :now')
            ->setParameter('now', new \DateTime())
            ->orderBy('p.datePublication', 'DESC');

        $total = (clone $qb)->select('COUNT(p.id)')->getQuery()->getSingleScalarResult();
        $postes = $qb->setFirstResult($offset)->setMaxResults($limit)->getQuery()->getResult();

        $data = array_map(fn (Poste $p) => $this->serializePoste($p), $postes);

        return new JsonResponse([
            'total' => (int) $total,
            'page' => $page,
            'limit' => $limit,
            'items' => $data,
        ]);
    }

    /**
     * Détail d'un post par ID
     * GET /api/posts/{id}
     */
    #[Route('/{id}', name: 'app_api_posts_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Poste $poste): JsonResponse
    {
        if ($poste->getStatut() === Etats::SUPPRIME) {
            return new JsonResponse(['error' => 'Post supprimé'], 404);
        }
        if ($poste->getDatePublication() > new \DateTime()) {
            return new JsonResponse(['error' => 'Post non publié'], 404);
        }

        return new JsonResponse($this->serializePoste($poste, true));
    }

    private function serializePoste(Poste $poste, bool $full = false): array
    {
        $data = [
            'id' => $poste->getId(),
            'titre' => $poste->getTitrePoste(),
            'categorie' => $poste->getCategorie(),
            'contenu' => $full ? $poste->getContenu() : mb_substr($poste->getContenu(), 0, 200),
            'datePublication' => $poste->getDatePublication()?->format('c'),
            'auteur' => $poste->getAuteur() ? [
                'id' => $poste->getAuteur()->getId(),
                'nom' => trim(($poste->getAuteur()->getNom() ?? '') . ' ' . ($poste->getAuteur()->getPrenom() ?? '')),
            ] : null,
            'likes' => $poste->getLikesCount(),
            'dislikes' => $poste->getDislikesCount(),
        ];

        if ($poste->getImageName()) {
            $request = $this->requestStack->getCurrentRequest();
            $baseUrl = $request ? $request->getSchemeAndHttpHost() : '';
            $data['imageUrl'] = $baseUrl . '/images/posts/' . $poste->getImageName();
        }

        return $data;
    }
}
