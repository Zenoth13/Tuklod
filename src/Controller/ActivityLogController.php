<?php

namespace App\Controller;

use App\Repository\ActivityLogRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/activity-logs')]
class ActivityLogController extends AbstractController
{
    #[Route('/', name: 'app_activity_log_index', methods: ['GET'])]
    public function index(ActivityLogRepository $activityLogRepository, Request $request): Response
    {
        // Filters
        $userFilter = $request->query->get('user');
        $actionFilter = $request->query->get('action');
        $dateFilter = $request->query->get('date');

        $logsQuery = $activityLogRepository->createQueryBuilder('a');

        if ($userFilter) {
            $logsQuery->andWhere('a.username = :user')
                      ->setParameter('user', $userFilter);
        }

        if ($actionFilter) {
            $logsQuery->andWhere('a.action = :action')
                      ->setParameter('action', $actionFilter);
        }

        if ($dateFilter) {
            $logsQuery->andWhere('DATE(a.createdAt) = :date')
                      ->setParameter('date', $dateFilter);
        }

        $logsQuery->orderBy('a.createdAt', 'DESC');

        $logs = $logsQuery->getQuery()->getResult();

        return $this->render('activity_log/index.html.twig', [
            'logs' => $logs,
        ]);
    }

    #[Route('/reset', name: 'app_activity_log_reset', methods: ['POST'])]
    public function reset(ActivityLogRepository $activityLogRepository, EntityManagerInterface $em): \Symfony\Component\HttpFoundation\RedirectResponse
    {
        $logs = $activityLogRepository->findAll();

        foreach ($logs as $log) {
            $em->remove($log);
        }

        $em->flush();

        $this->addFlash('success', 'All activity logs have been cleared.');

        return $this->redirectToRoute('app_activity_log_index');
    }
}
