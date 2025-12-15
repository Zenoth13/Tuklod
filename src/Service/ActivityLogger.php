<?php

namespace App\Service;

use App\Entity\User;
use App\Entity\ActivityLog;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;

class ActivityLogger
{
    private EntityManagerInterface $entityManager;
    private Security $security;

    public function __construct(EntityManagerInterface $entityManager, Security $security)
    {
        $this->entityManager = $entityManager;
        $this->security = $security;
    }

    public function log(string $action, $details = null): void
    {
        /** @var User|null $user */
        $user = $this->security->getUser();

        $activity = new ActivityLog();
        $activity->setUsername($user ? $user->getUserIdentifier() : 'Guest');
        $activity->setRole($user ? $user->getRoles()[0] : 'ROLE_USER');
        $activity->setAction($action);

        if ($details !== null) {
            // Convert entity to array if object
            if (is_object($details)) {
                $details = $this->entityToArray($details);
            }

            // Encode as JSON if not string
            if (!is_string($details)) {
                $details = json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }

            $activity->setAffectedData($details);
        } else {
            $activity->setAffectedData(null);
        }

        $activity->setCreatedAt(new \DateTime());

        $this->entityManager->persist($activity);
        $this->entityManager->flush();
    }

    private function entityToArray(object $entity): array
    {
        // Customize per entity type
        switch (get_class($entity)) {
            case \App\Entity\Movie::class:
                return [
                    'id' => $entity->getId(),
                    'title' => $entity->getTitle(),
                    'description' => $entity->getDescription(),
                    'releaseDate' => $entity->getReleaseDate()?->format('Y-m-d'),
                ];

            case \App\Entity\Booking::class:
                return [
                    'id' => $entity->getId(),
                    'customerName' => $entity->getCustomerName(),
                    'movieTitle' => $entity->getMovieTitle(),
                    'showtime' => $entity->getShowtime()?->format('Y-m-d H:i'),
                    'seats' => $entity->getSeats(),
                    'status' => $entity->getStatus(),
                ];

            case \App\Entity\Showtime::class:
                return [
                    'id' => $entity->getId(),
                    'movie' => $entity->getMovie()?->getTitle(),
                    'startTime' => $entity->getStartTime()?->format('H:i'),
                    'endTime' => $entity->getEndTime()?->format('H:i'),
                ];

            case \App\Entity\Customer::class:
                return [
                    'id' => $entity->getId(),
                    'fullName' => $entity->getFullName(),
                    'email' => $entity->getEmail(),
                    'phone' => $entity->getPhoneNumber(),
                ];

            default:
                // Fallback for unknown objects
                return ['id' => method_exists($entity, 'getId') ? $entity->getId() : null];
        }
    }
}
