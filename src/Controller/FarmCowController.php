<?php

namespace App\Controller;

use App\Entity\Cow;
use App\Exception\BusinessException;
use App\Form\CowType;
use App\Repository\CowRepository;
use App\Service\CowService;
use App\Service\FarmService;
use App\Service\FlashNotifier;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/farms/{farmUuid}/cows')]
final class FarmCowController extends AbstractController
{

    public function __construct(
        private CowService $cowService,
        private FarmService $farmService,
        private CowRepository $cowRepository,
        private FlashNotifier $flash
    ) {}

    #[Route(name: 'app_cow_index', methods: ['GET'])]
    public function index(
        string $farmUuid,
        PaginatorInterface $paginator,
        Request $request
    ): Response {
        $farm = $this->farmService->findByUuid($farmUuid);

        $query = $this->cowRepository->listAll($farm);

        $cows = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('cow/index.html.twig', [
            'farm' => $farm,
            'cows' => $cows,
        ]);
    }

    #[Route('/new', name: 'app_cow_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        string $farmUuid
    ): Response {
        $cow = new Cow();
        $form = $this->createForm(CowType::class, $cow);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            try {
                $this->cowService->save($cow, $farmUuid);

                $this->flash->success('Vaca cadastrada com sucesso.');
            } catch (BusinessException $ex) {
                $this->flash->error($ex->getMessage());

                return $this->redirectToRoute('app_cow_new', [
                    'farmUuid' => $farmUuid
                ]);
            }

            return $this->redirectToRoute('app_cow_index', [
                'farmUuid' => $farmUuid
            ], Response::HTTP_SEE_OTHER);
        }

        return $this->render('cow/new.html.twig', [
            'cow' => $cow,
            'farmUuid' => $farmUuid,
            'form' => $form,
        ]);
    }

    #[Route('/{cowUuid}', name: 'app_cow_show', methods: ['GET'])]
    public function show(string $farmUuid, string $cowUuid): Response
    {
        $cow = $this->cowService->findByUuidAndFarm($cowUuid, $farmUuid);

        return $this->render('cow/show.html.twig', [
            'cow' => $cow,
        ]);
    }

    #[Route('/{cowUuid}/edit', name: 'app_cow_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        string $farmUuid,
        string $cowUuid
    ): Response {

        $cow = $this->cowService->findByUuidAndFarm($cowUuid, $farmUuid);

        $form = $this->createForm(CowType::class, $cow);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            try {
                $this->cowService->update($cow);

                $this->flash->success(
                    'Cadastro de vaca atualizado com sucesso!'
                );
            } catch (BusinessException $ex) {
                $this->flash->error($ex->getMessage());

                return $this->redirectToRoute('app_cow_edit', [
                    'farmUuid' => $farmUuid,
                    'cowUuid' => $cowUuid
                ], Response::HTTP_SEE_OTHER);
            }

            return $this->redirectToRoute('app_cow_index', [
                'farmUuid' => $farmUuid
            ], Response::HTTP_SEE_OTHER);
        }

        return $this->render('cow/edit.html.twig', [
            'cow' => $cow,
            'form' => $form,
        ]);
    }

    #[Route('/{cowUuid}', name: 'app_cow_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        string $farmUuid,
        string $cowUuid
    ): Response {

        if (!$this->isCsrfTokenValid(
            'delete' . $cowUuid,
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        $this->cowService->delete($cowUuid, $farmUuid);

        $this->flash->success('Cadastro de Vaca excluído!');

        return $this->redirectToRoute('app_cow_index', [
            'farmUuid' => $farmUuid
        ], Response::HTTP_SEE_OTHER);
    }
}
