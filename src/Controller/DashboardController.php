<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Entity\Etats;
use App\Entity\Poste;
use App\Repository\CommentaireRepository;
use App\Repository\PosteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Component\HttpFoundation\Request;

#[Route('/admin')]
class DashboardController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly PosteRepository $posteRepository,
        private readonly CommentaireRepository $commentaireRepository,
    ) {
    }

    /**
     * Tableau de bord avec statistiques (admin et coach)
     */
    #[Route('/dashboard', name: 'app_dashboard', methods: ['GET'])]
    public function dashboard(SessionInterface $session): Response
    {
        if (!$session->has('user')) {
            return $this->redirectToRoute('app_login');
        }

        $role = $session->get('user')['role'] ?? null;
        if (!in_array($role, ['admin', 'coach'])) {
            $this->addFlash('error', 'Accès réservé aux administrateurs et coaches.');
            return $this->redirectToRoute('app_poste_index');
        }

        // Statistiques
        $nbPosts = $this->posteRepository->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->getQuery()
            ->getSingleScalarResult();

        $nbPostsActifs = $this->posteRepository->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.statut = :statut')
            ->setParameter('statut', Etats::ACTIF)
            ->getQuery()
            ->getSingleScalarResult();

        $nbCommentaires = $this->commentaireRepository->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->where('c.statut = :statut')
            ->setParameter('statut', Etats::ACTIF)
            ->getQuery()
            ->getSingleScalarResult();

        // Posts les plus populaires (likes)
        $postsPopulaires = $this->posteRepository->createQueryBuilder('p')
            ->where('p.statut != :supprime')
            ->setParameter('supprime', Etats::SUPPRIME)
            ->orderBy('p.datePublication', 'DESC')
            ->setMaxResults(50)
            ->getQuery()
            ->getResult();

        usort($postsPopulaires, fn (Poste $a, Poste $b) => $b->getLikesCount() - $a->getLikesCount());
        $postsPopulaires = array_slice($postsPopulaires, 0, 5);

        // Répartition par catégorie
        $parCategorie = $this->posteRepository->createQueryBuilder('p')
            ->select('p.categorie, COUNT(p.id) as nb')
            ->where('p.statut != :supprime')
            ->setParameter('supprime', Etats::SUPPRIME)
            ->groupBy('p.categorie')
            ->getQuery()
            ->getResult();

        return $this->render('dashboard/index.html.twig', [
            'nbPosts' => $nbPosts,
            'nbPostsActifs' => $nbPostsActifs,
            'nbCommentaires' => $nbCommentaires,
            'postsPopulaires' => $postsPopulaires,
            'parCategorie' => $parCategorie,
        ]);
    }

    /**
     * Page modération - liste tous les posts (admin uniquement)
     */
    #[Route('/moderation', name: 'app_moderation', methods: ['GET'])]
    public function moderation(
        SessionInterface $session,
        Request $request,
        PaginatorInterface $paginator
    ): Response {
        if (!$session->has('user')) {
            return $this->redirectToRoute('app_login');
        }

        if (($session->get('user')['role'] ?? null) !== 'admin') {
            $this->addFlash('error', 'Accès réservé aux administrateurs.');
            return $this->redirectToRoute('app_poste_index');
        }

        $qb = $this->posteRepository->createQueryBuilder('p')
            ->orderBy('p.datePublication', 'DESC');

        $pagination = $paginator->paginate(
            $qb->getQuery(),
            $request->query->getInt('page', 1),
            15
        );

        return $this->render('dashboard/moderation.html.twig', [
            'pagination' => $pagination,
        ]);
    }
}
