<?php

namespace App\Repository;

use App\Entity\Favori;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Favori>
 */
class FavoriRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Favori::class);
    }

    /**
     * Vérifie si un poste est en favori pour un utilisateur
     */
    public function findOneByUserAndPoste($user, $poste): ?Favori
    {
        return $this->createQueryBuilder('f')
            ->where('f.user = :user')
            ->andWhere('f.poste = :poste')
            ->setParameter('user', $user)
            ->setParameter('poste', $poste)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Trouve tous les favoris d'un utilisateur
     */
    public function findByUser($user): array
    {
        return $this->createQueryBuilder('f')
            ->where('f.user = :user')
            ->setParameter('user', $user)
            ->orderBy('f.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
