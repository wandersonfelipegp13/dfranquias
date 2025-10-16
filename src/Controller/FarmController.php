<?php

namespace App\Controller;

use App\Entity\Farm;
use App\Exception\BusinessException;
use App\Exception\EntityInUseException;
use App\Form\FarmType;
use App\Repository\FarmRepository;
use App\Service\FarmService;
use App\Service\FlashNotifier;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/farms')]
final class FarmController extends AbstractController
{

    public function __construct(
        private FlashNotifier $flash,
        private FarmService $service,
        private FarmRepository $repository
    ) {}

    #[Route(name: 'app_farm_index', methods: ['GET'])]
    public function index(
        PaginatorInterface $paginator,
        Request $request
    ): Response {

        $query = $this->repository->listAll();

        $farms = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('farm/index.html.twig', [
            'farms' => $farms
        ]);
    }

    #[Route('/new', name: 'app_farm_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $farm = new Farm();
        $form = $this->createForm(FarmType::class, $farm);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($farm);
            $entityManager->flush();

            $this->flash->success(
                'Fazenda cadastrada com sucesso!',
                $farm->getUuid(),
                'app_farm_show'
            );

            return $this->redirectToRoute(
                'app_farm_index',
                [],
                Response::HTTP_SEE_OTHER
            );
        }

        return $this->render('farm/new.html.twig', [
            'farm' => $farm,
            'form' => $form,
        ]);
    }

    #[Route('/{uuid}', name: 'app_farm_show', methods: ['GET'])]
    public function show(string $uuid): Response
    {
        $farm = $this->service->findByUuid($uuid);

        return $this->render('farm/show.html.twig', [
            'farm' => $farm,
        ]);
    }

    #[Route('/{uuid}/edit', name: 'app_farm_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        string $uuid,
        EntityManagerInterface $entityManager
    ): Response {
        $farm = $this->service->findByUuid($uuid);

        $form = $this->createForm(FarmType::class, $farm);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            try {
                $this->service->update($farm);

                $this->flash->success(
                    'Cadastro de fazenda atualizado com sucesso!',
                    $farm->getUuid(),
                    'app_farm_show'
                );
            } catch (BusinessException $ex) {
                $this->flash->error($ex->getMessage());
            }

            return $this->redirectToRoute(
                'app_farm_index',
                [],
                Response::HTTP_SEE_OTHER
            );
        }

        return $this->render('farm/edit.html.twig', [
            'farm' => $farm,
            'form' => $form,
        ]);
    }

    #[Route('/{uuid}', name: 'app_farm_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        string $uuid
    ): Response {

        if (!$this->isCsrfTokenValid(
            'delete' . $uuid,
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        try {
            $this->service->delete($uuid);

            $this->flash->success(
                'Cadastro de fazenda excluído com sucesso!'
            );
        } catch (EntityInUseException $ex) {
            $this->flash->error($ex->getMessage());
        }

        return $this->redirectToRoute(
            'app_farm_index',
            [],
            Response::HTTP_SEE_OTHER
        );
    }
}
