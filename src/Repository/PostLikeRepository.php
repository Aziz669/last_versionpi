<?php

namespace App\Repository;

use App\Entity\PostLike;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PostLike>
 */
class PostLikeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PostLike::class);
    }

    /**
     * Trouve le like/dislike d'un utilisateur pour un poste
     */
    public function findOneByUserAndPoste($user, $poste): ?PostLike
    {
        return $this->createQueryBuilder('pl')
            ->where('pl.user = :user')
            ->andWhere('pl.poste = :poste')
            ->setParameter('user', $user)
            ->setParameter('poste', $poste)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
