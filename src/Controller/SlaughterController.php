<?php

namespace App\Controller;

use App\Form\CowSlaughterFilterType;
use App\Repository\CowRepository;
use App\Service\CowService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/slaughter')]
final class SlaughterController extends AbstractController
{
    #[Route(name: 'app_slaughter')]
    public function index(
        CowRepository $cowRepository,
        PaginatorInterface $paginator,
        Request $request
    ): Response {

        $query = $cowRepository->listAllForSlaughter();

        $cows = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('slaughter/index.html.twig', [
            'cows' => $cows,
        ]);
    }

    #[Route('/{cowUuid}', name: 'app_slaughter_send', methods: ['POST'])]
    public function sendToSlaughter(
        string $cowUuid,
        Request $request,
        CowService $cowService
    ): Response {

        if (!$this->isCsrfTokenValid(
            'send_to_slaughter' . $cowUuid,
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        $cowService->sendToSlaughter($cowUuid);

        return $this->redirectToRoute('app_slaughter', []);
    }

    #[Route('/report', name: 'app_slaughter_report', methods: ['GET'])]
    public function report(
        CowRepository $cowRepository,
        PaginatorInterface $paginator,
        Request $request
    ): Response {

        $form = $this->createForm(CowSlaughterFilterType::class, null, [
            'method' => 'GET',
            'csrf_protection' => false,
        ]);
        $form->handleRequest($request);

        $filters = $form->getData() ?? [];

        $query = $cowRepository->listAllSlaughtered(
            $filters['farm'] ?? null,
            $filters['startDate'] ?? null,
            $filters['endDate'] ?? null
        );

        $cows = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('slaughter/_report.html.twig', [
            'form' => $form->createView(),
            'cows' => $cows,
        ]);
    }
}
