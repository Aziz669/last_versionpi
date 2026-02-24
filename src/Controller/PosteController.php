<?php

namespace App\Controller;

use App\Entity\Commentaire;
use App\Entity\Etats;
use App\Entity\Poste;
use App\Entity\User;
use App\Form\CommentaireType;
use App\Form\PosteType;
use App\Repository\PosteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Knp\Component\Pager\PaginatorInterface;

#[Route('/poste')]
class PosteController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    /**
     * Liste tous les posts (accessible à tous) - avec recherche et filtre par catégorie
     */
    #[Route('/', name: 'app_poste_index', methods: ['GET'])]
    public function index(
        Request $request,
        PosteRepository $posteRepository,
        PaginatorInterface $paginator,
        SessionInterface $session
    ): Response {
        $user = null;
        if ($session->has('user')) {
            $userSession = $session->get('user');
            $userId = $userSession['id'];
            $user = $this->entityManager->getRepository(User::class)->find($userId);
        }

        $search = $request->query->get('q');
        $categorie = $request->query->get('categorie');
        $queryBuilder = $posteRepository->getQueryBuilderWithFilters($search, $categorie)->getQuery();

        $pagination = $paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('poste/index.html.twig', [
            'pagination' => $pagination,
            'user' => $user,
            'search' => $search,
            'categorie' => $categorie,
        ]);
    }

    /**
     * Liste des posts créés par l'utilisateur connecté (voir / modifier / supprimer uniquement ses posts)
     */
    #[Route('/mes-posts', name: 'app_poste_mes_posts', methods: ['GET'])]
    public function mesPosts(
        Request $request,
        PosteRepository $posteRepository,
        PaginatorInterface $paginator,
        SessionInterface $session
    ): Response {
        if (!$session->has('user')) {
            $this->addFlash('error', 'Vous devez être connecté pour voir vos posts.');
            return $this->redirectToRoute('app_poste_index');
        }

        $userSession = $session->get('user');
        $userId = $userSession['id'];
        $user = $this->entityManager->getRepository(User::class)->find($userId);
        if (!$user) {
            $this->addFlash('error', 'Utilisateur non trouvé.');
            return $this->redirectToRoute('app_poste_index');
        }

        $search = $request->query->get('q');
        $categorie = $request->query->get('categorie');
        $statut = $request->query->get('statut');
        $queryBuilder = $posteRepository->getQueryBuilderByAuteurWithFilters($user, $search, $categorie, $statut)->getQuery();
        $pagination = $paginator->paginate(
            $queryBuilder,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('poste/mes_posts.html.twig', [
            'pagination' => $pagination,
            'user' => $user,
            'search' => $search,
            'categorie' => $categorie,
            'statut' => $statut,
        ]);
    }

    /**
     * Créer un nouveau post (tout utilisateur connecté)
     */
    #[Route('/new', name: 'app_poste_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        SessionInterface $session
    ): Response {
        if (!$session->has('user')) {
            $this->addFlash('error', 'Vous devez être connecté pour créer un post.');
            return $this->redirectToRoute('app_poste_index');
        }

        $userSession = $session->get('user');
        $userId = $userSession['id'];
        $user = $this->entityManager->getRepository(User::class)->find($userId);

        if (!$user) {
            $this->addFlash('error', 'Utilisateur non trouvé.');
            return $this->redirectToRoute('app_poste_index');
        }

        $poste = new Poste();
        $poste->setAuteur($user);
        $poste->setDatecreation(new \DateTime());
        $poste->setHeurecreation(new \DateTime());
        $poste->setDatePublication(new \DateTime());

        $form = $this->createForm(PosteType::class, $poste);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($poste->getDatePublication() === null) {
                $poste->setDatePublication(new \DateTime());
            }
            $this->entityManager->persist($poste);
            $this->entityManager->flush();

            $this->addFlash('success', $poste->getDatePublication() > new \DateTime()
                ? 'Publication programmée enregistrée.'
                : 'Post créé avec succès.');
            return $this->redirectToRoute('app_poste_index');
        }

        return $this->render('poste/new.html.twig', [
            'poste' => $poste,
            'form' => $form->createView(),
        ]);
    }

    /**
     * Afficher un post spécifique + formulaire d'ajout de commentaire (tout utilisateur connecté)
     */
    #[Route('/{id}', name: 'app_poste_show', methods: ['GET', 'POST'])]
    public function show(
        Request $request,
        Poste $poste,
        SessionInterface $session
    ): Response {
        if ($poste->getStatut() === 'Supprimé') {
            throw $this->createNotFoundException('Ce post a été supprimé.');
        }

        $now = new \DateTime();
        $isScheduled = $poste->getDatePublication() > $now;
        $isAuthor = false;

        $user = null;
        $userLike = null;
        $isFavori = false;
        $formCommentaire = null;

        if ($session->has('user')) {
            $userSession = $session->get('user');
            $userId = $userSession['id'];
            $user = $this->entityManager->getRepository(User::class)->find($userId);
            if ($user && $poste->getAuteur() && (int) $poste->getAuteur()->getId() === (int) $user->getId()) {
                $isAuthor = true;
            }

            // Vérifier si l'utilisateur a liké/disliké ce post
            $postLikeRepo = $this->entityManager->getRepository(\App\Entity\PostLike::class);
            $userLike = $postLikeRepo->findOneByUserAndPoste($user, $poste);

            // Vérifier si le post est en favori
            $favoriRepo = $this->entityManager->getRepository(\App\Entity\Favori::class);
            $favori = $favoriRepo->findOneByUserAndPoste($user, $poste);
            $isFavori = $favori !== null;

            // Formulaire d'ajout de commentaire (tout utilisateur connecté)
            $commentaire = new Commentaire();
            $commentaire->setPoste($poste);
            $commentaire->setAuteur($user);
            $commentaire->setDateCommentaire(new \DateTime());
            $commentaire->setHeureCommentaire(new \DateTime());
            $formCommentaire = $this->createForm(CommentaireType::class, $commentaire);
            $formCommentaire->handleRequest($request);

            if ($isScheduled && !$isAuthor) {
                throw $this->createNotFoundException('Cette publication n\'est pas encore disponible.');
            }
            if ($formCommentaire->isSubmitted() && $formCommentaire->isValid()) {
                $poste->addCommentaire($commentaire);
                $this->entityManager->persist($commentaire);
                $this->entityManager->flush();
                if ($request->isXmlHttpRequest() || $request->headers->get('Accept') === 'application/json') {
                    return new JsonResponse([
                        'success' => true,
                        'comment' => [
                            'id' => $commentaire->getId(),
                            'contenu' => $commentaire->getContenu(),
                            'auteur' => $commentaire->getAuteur() ? trim($commentaire->getAuteur()->getNom() . ' ' . $commentaire->getAuteur()->getPrenom()) ?: $commentaire->getAuteur()->getEmail() : 'Anonyme',
                            'date' => $commentaire->getDateCommentaire() ? $commentaire->getDateCommentaire()->format('d/m/Y') : '',
                            'heure' => $commentaire->getHeureCommentaire() ? $commentaire->getHeureCommentaire()->format('H:i') : '',
                        ],
                    ]);
                }
                $this->addFlash('success', 'Commentaire ajouté.');
                return $this->redirectToRoute('app_poste_show', ['id' => $poste->getId()]);
            }
        }

        if ($isScheduled && !$isAuthor) {
            throw $this->createNotFoundException('Cette publication n\'est pas encore disponible.');
        }

        // Récupérer les commentaires actifs (relation Poste -> Commentaire)
        $commentaireRepo = $this->entityManager->getRepository(Commentaire::class);
        $commentaires = $commentaireRepo->findActiveByPoste($poste);

        return $this->render('poste/show.html.twig', [
            'poste' => $poste,
            'commentaires' => $commentaires,
            'user' => $user,
            'userLike' => $userLike,
            'isFavori' => $isFavori,
            'formCommentaire' => $formCommentaire ? $formCommentaire->createView() : null,
            'isScheduled' => $isScheduled,
            'isAuthor' => $isAuthor,
        ]);
    }

    /**
     * API JSON : liste des commentaires d'un post (pour rafraîchissement temps réel)
     */
    #[Route('/{id}/commentaires', name: 'app_poste_commentaires_json', methods: ['GET'])]
    public function commentairesJson(Poste $poste, SessionInterface $session): JsonResponse
    {
        if ($poste->getStatut() === 'Supprimé') {
            return new JsonResponse(['error' => 'Post supprimé'], 404);
        }
        $now = new \DateTime();
        if ($poste->getDatePublication() > $now) {
            if (!$session->has('user')) {
                return new JsonResponse(['error' => 'Non autorisé'], 403);
            }
            $user = $this->entityManager->getRepository(User::class)->find($session->get('user')['id']);
            if (!$user || !$poste->getAuteur() || (int) $poste->getAuteur()->getId() !== (int) $user->getId()) {
                return new JsonResponse(['error' => 'Non autorisé'], 403);
            }
        }

        $commentaireRepo = $this->entityManager->getRepository(Commentaire::class);
        $commentaires = $commentaireRepo->findActiveByPoste($poste);
        $user = $session->has('user') ? $this->entityManager->getRepository(User::class)->find($session->get('user')['id']) : null;

        $sessionUser = $session->has('user') ? $session->get('user') : null;
        $data = array_map(function ($c) use ($user, $sessionUser) {
            $auteur = $c->getAuteur();
            $nom = $auteur ? trim(($auteur->getNom() ?? '') . ' ' . ($auteur->getPrenom() ?? '')) : '';
            if ($nom === '') {
                $nom = $auteur ? $auteur->getEmail() : 'Anonyme';
            }
            $canEdit = $user && $auteur && (int) $auteur->getId() === (int) $user->getId();
            $isAdmin = $sessionUser && ($sessionUser['role'] ?? null) === 'admin';
            if ($isAdmin) {
                $canEdit = true;
            }
            return [
                'id' => $c->getId(),
                'contenu' => $c->getContenu(),
                'auteur' => $nom,
                'date' => $c->getDateCommentaire() ? $c->getDateCommentaire()->format('d/m/Y') : '',
                'heure' => $c->getHeureCommentaire() ? $c->getHeureCommentaire()->format('H:i') : '',
                'canEdit' => $canEdit,
            ];
        }, $commentaires);

        return new JsonResponse(['commentaires' => $data]);
    }

    /**
     * Modifier un post (Admin ou Coach - propriétaire uniquement)
     */
    #[Route('/{id}/edit', name: 'app_poste_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Poste $poste,
        SessionInterface $session
    ): Response {
        if (!$session->has('user')) {
            $this->addFlash('error', 'Vous devez être connecté pour modifier un post.');
            return $this->redirectToRoute('app_poste_index');
        }

        $userSession = $session->get('user');
        $userId = $userSession['id'];
        $user = $this->entityManager->getRepository(User::class)->find($userId);

        // Auteur ou admin peut modifier (admin = modération avancée)
        $isAdmin = ($userSession['role'] ?? null) === 'admin';
        $isAuthor = $poste->getAuteur() && (int) $poste->getAuteur()->getId() === (int) $user->getId();
        if (!$isAuthor && !$isAdmin) {
            $this->addFlash('error', 'Vous ne pouvez modifier que vos propres posts.');
            return $this->redirectToRoute('app_poste_show', ['id' => $poste->getId()]);
        }

        $form = $this->createForm(PosteType::class, $poste);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            $this->addFlash('success', 'Post modifié avec succès.');
            return $this->redirectToRoute('app_poste_show', ['id' => $poste->getId()]);
        }

        return $this->render('poste/edit.html.twig', [
            'poste' => $poste,
            'form' => $form->createView(),
        ]);
    }

    /**
     * Supprimer un post (auteur ou admin uniquement)
     */
    #[Route('/{id}/delete', name: 'app_poste_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Poste $poste,
        SessionInterface $session
    ): Response {
        if (!$session->has('user')) {
            $this->addFlash('error', 'Vous devez être connecté pour supprimer un post.');
            return $this->redirectToRoute('app_poste_index');
        }

        $userSession = $session->get('user');
        $userId = $userSession['id'];
        $user = $this->entityManager->getRepository(User::class)->find($userId);

        // Auteur ou admin peut supprimer
        $isAdmin = ($userSession['role'] ?? null) === 'admin';
        $isAuthor = $poste->getAuteur() && (int) $poste->getAuteur()->getId() === (int) $user->getId();
        if (!$isAuthor && !$isAdmin) {
            $this->addFlash('error', 'Vous ne pouvez supprimer que vos propres posts.');
            return $this->redirectToRoute('app_poste_show', ['id' => $poste->getId()]);
        }

        if ($this->isCsrfTokenValid('delete'.$poste->getId(), $request->request->get('_token'))) {
            $poste->Supprimer();
            $this->entityManager->flush();

            $this->addFlash('success', 'Post supprimé avec succès.');
        }

        return $this->redirectToRoute('app_poste_index');
    }
}
