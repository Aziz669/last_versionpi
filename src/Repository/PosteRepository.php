<?php

namespace App\Repository;

use App\Entity\Poste;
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
    public function getQueryBuilderByAuteur($auteur)
    {
        return $this->createQueryBuilder('p')
            ->where('p.auteur = :auteur')
            ->setParameter('auteur', $auteur)
            ->orderBy('p.datePublication', 'DESC');
    }
}
