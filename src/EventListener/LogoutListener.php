<?php

namespace App\EventListener;

use App\Service\ActivityLogger;
use Symfony\Component\Security\Http\Event\LogoutEvent;

class LogoutListener
{
    public function __construct(private ActivityLogger $logger)
    {
    }

    public function onLogoutEvent(LogoutEvent $event): void
    {
        $this->logger->log('Logout');
    }
}
