<?php

namespace App\Controller;

use App\Exception\FarmAlreadyHasVeterinarianException;
use App\Repository\VeterinarianRepository;
use App\Service\FarmService;
use App\Service\FlashNotifier;
use App\Service\VeterinarianService;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/farms/{farmUuid}/veterinarians')]
final class FarmVeterinarianController extends AbstractController
{

    public function __construct(
        private EntityManagerInterface $entityManager,
        private FarmService $farmService,
        private VeterinarianService $veterinarianService,
        private VeterinarianRepository $veterinarianRepository,
        private FlashNotifier $flash
    ) {}

    #[Route(name: 'app_farm_veterinarians_index')]
    public function index(
        string $farmUuid,
        PaginatorInterface $paginator,
        Request $request
    ): Response {

        $farm = $this->farmService->findByUuid($farmUuid);

        $query = $this->veterinarianRepository->listAll($farm);

        $veterinarians = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('farm_veterinarian/index.html.twig', [
            'farm' => $farm,
            'veterinarians' => $veterinarians
        ]);
    }

    #[Route(
        '/{vetUuid}',
        name: 'app_farm_veterinarian_disassociate',
        methods: ['DELETE']
    )]
    public function disassociate(
        string $farmUuid,
        string $vetUuid,
        Request $request
    ) {

        if (!$this->isCsrfTokenValid(
            'desassosiate' . $farmUuid . '_' . $vetUuid,
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        $this->farmService->disassociate($farmUuid, $vetUuid);

        $this->flash->success(
            "Veterinário(a) foi desvinculado(a)!"
        );

        return $this->redirectToRoute('app_farm_veterinarians_index', [
            'farmUuid' => $farmUuid
        ]);
    }

    #[Route(
        '/associate',
        name: 'app_farm_veterinarian_associate',
        methods: ['POST']
    )]
    public function associate(
        string $farmUuid,
        Request $request,
    ): Response {

        if (!$this->isCsrfTokenValid(
            'associate' . $farmUuid,
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        $crmv = $request->request->get('crmv');

        try {
            $this->farmService->associate($farmUuid, $crmv);

            $this->flash->success(
                "Veterinário(a) vinculado(a)!"
            );
        } catch (NotFoundHttpException $ex) {
            $this->flash->error($ex->getMessage());

            return $this->redirectToRoute('app_farm_veterinarians_index', [
                'farmUuid' => $farmUuid
            ]);
        } catch (FarmAlreadyHasVeterinarianException $ex) {
            $this->flash->warning($ex->getMessage());
        }

        return $this->redirectToRoute('app_farm_veterinarians_index', [
            'farmUuid' => $farmUuid
        ]);
    }
}
