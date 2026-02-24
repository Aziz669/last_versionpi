<?php

namespace App\Repository;

use App\Entity\Poste;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Poste>
 */
class PosteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Poste::class);
    }

    /**
     * Trouve tous les posts actifs triés par date de publication
     */
    public function findAllActive(): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.statut = :statut')
            ->setParameter('statut', 'Actif')
            ->orderBy('p.datePublication', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve les posts par auteur
     */
    public function findByAuteur($auteur): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.auteur = :auteur')
            ->setParameter('auteur', $auteur)
            ->orderBy('p.datePublication', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * QueryBuilder des posts d'un auteur (pour pagination)
     */
    public function getQueryBuilderByAuteur(User $auteur): \Doctrine\ORM\QueryBuilder
    {
        return $this->createQueryBuilder('p')
            ->where('p.auteur = :auteur')
            ->setParameter('auteur', $auteur)
            ->orderBy('p.datePublication', 'DESC');
    }

    /**
     * QueryBuilder avec recherche et filtres (liste publique)
     * @param string|null $search Mot-clé (titre ou contenu)
     * @param string|null $categorie Catégorie
     */
    public function getQueryBuilderWithFilters(?string $search, ?string $categorie): \Doctrine\ORM\QueryBuilder
    {
        $qb = $this->createQueryBuilder('p')
            ->where('p.statut != :supprime')
            ->andWhere('p.datePublication <= :now')
            ->setParameter('supprime', 'Supprimé')
            ->setParameter('now', new \DateTime())
            ->orderBy('p.datePublication', 'DESC');

        if ($search && trim($search) !== '') {
            $qb->andWhere('p.titrePoste LIKE :search OR p.contenu LIKE :search')
                ->setParameter('search', '%' . trim($search) . '%');
        }

        if ($categorie && trim($categorie) !== '') {
            $qb->andWhere('p.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        return $qb;
    }

    /**
     * QueryBuilder pour "mes posts" avec filtres
     */
    public function getQueryBuilderByAuteurWithFilters(User $auteur, ?string $search, ?string $categorie, ?string $statut): \Doctrine\ORM\QueryBuilder
    {
        $qb = $this->createQueryBuilder('p')
            ->where('p.auteur = :auteur')
            ->setParameter('auteur', $auteur)
            ->orderBy('p.datePublication', 'DESC');

        if ($search && trim($search) !== '') {
            $qb->andWhere('p.titrePoste LIKE :search OR p.contenu LIKE :search')
                ->setParameter('search', '%' . trim($search) . '%');
        }

        if ($categorie && trim($categorie) !== '') {
            $qb->andWhere('p.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        if ($statut && trim($statut) !== '') {
            $qb->andWhere('p.statut = :statut')
                ->setParameter('statut', $statut);
        }

        return $qb;
    }
}
