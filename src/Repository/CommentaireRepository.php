<?php

namespace App\Repository;

use App\Entity\Commentaire;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Commentaire>
 */
class CommentaireRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Commentaire::class);
    }

    /**
     * Trouve tous les commentaires actifs d'un poste
     */
    public function findActiveByPoste($poste): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.poste = :poste')
            ->andWhere('c.statut = :statut')
            ->setParameter('poste', $poste)
            ->setParameter('statut', 'Actif')
            ->orderBy('c.date_commentaire', 'ASC')
            ->addOrderBy('c.heure_commentaire', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
