<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

final class FlashNotifier
{
    private FlashBagInterface $flashBag;

    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
        RequestStack $requestStack
    ) {
        $this->flashBag = $requestStack->getSession()->getBag('flashes');
    }

    public function success(
        string $message,
        ?string $uuid = null,
        ?string $route = null
    ): void {
        if ($uuid) {
            $message .= ' <a class="alert-link" href="' .
                $this->urlGenerator->generate($route, ['uuid' => $uuid]) .
                '">Ver detalhes.</a>';
        }

        $this->flashBag->add('success', $message);
    }

    public function error(string $message): void
    {
        $this->flashBag->add('danger', $message);
    }

    public function warning(string $message): void
    {
        $this->flashBag->add('warning', $message);
    }
}
