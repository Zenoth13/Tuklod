<?php

namespace App\Repository;

use App\Entity\ActivityLog;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ActivityLog>
 */
class ActivityLogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ActivityLog::class);
    }

    public function findByFilters($username = null, $action = null, $date = null)
{
    $qb = $this->createQueryBuilder('a');

    if ($username) {
        $qb->andWhere('a.username = :username')
           ->setParameter('username', $username);
    }

    if ($action) {
        $qb->andWhere('a.action = :action')
           ->setParameter('action', $action);
    }

    if ($date) {
        // Convert the date string to a DateTime object
        $startDate = new \DateTime($date);
        $endDate = (clone $startDate)->modify('+1 day');

        $qb->andWhere('a.createdAt >= :startDate')
           ->andWhere('a.createdAt < :endDate')
           ->setParameter('startDate', $startDate)
           ->setParameter('endDate', $endDate);
    }

    return $qb->getQuery()->getResult();
}

}
