<?php

namespace App\Controller;

use App\Entity\Veterinarian;
use App\Form\VeterinarianType;
use App\Repository\VeterinarianRepository;
use App\Service\VeterinarianService;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/veterinarians')]
final class VeterinarianController extends AbstractController
{

    public function __construct(
        private EntityManagerInterface $entityManager,
        private VeterinarianRepository $repository,
        private VeterinarianService $service
    ) {
        $this->entityManager = $entityManager;
        $this->repository = $repository;
        $this->service = $service;
    }

    #[Route(name: 'app_veterinarian_index', methods: ['GET'])]
    public function index(
        PaginatorInterface $paginator,
        Request $request
    ): Response {
        $query = $this->repository->listAll();

        $veterinarians = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1), // page number
            10 // limit per page
        );

        return $this->render('veterinarian/index.html.twig', [
            'veterinarians' => $veterinarians,
        ]);
    }

    #[Route('/new', name: 'app_veterinarian_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $veterinarian = new Veterinarian();
        $form = $this->createForm(VeterinarianType::class, $veterinarian);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($veterinarian);
            $this->entityManager->flush();

            $this->successMessage(
                'Veterinário cadastrado com sucesso!',
                $veterinarian->getUuid()
            );

            return $this->redirectToRoute(
                'app_veterinarian_index',
                [],
                Response::HTTP_SEE_OTHER
            );
        }

        return $this->render('veterinarian/new.html.twig', [
            'veterinarian' => $veterinarian,
            'form' => $form,
        ]);
    }

    #[Route('/{uuid}', name: 'app_veterinarian_show', methods: ['GET'])]
    public function show(string $uuid): Response
    {
        $veterinarian = $this->service->findByUuid($uuid);

        return $this->render('veterinarian/show.html.twig', [
            'veterinarian' => $veterinarian,
        ]);
    }

    #[Route(
        '/{uuid}/edit',
        name: 'app_veterinarian_edit',
        methods: ['GET', 'POST']
    )]
    public function edit(string $uuid, Request $request): Response
    {
        $veterinarian = $this->service->findByUuid($uuid);

        $form = $this->createForm(VeterinarianType::class, $veterinarian);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            $this->successMessage(
                'Cadastro de veterinário atualizado com sucesso!',
                $veterinarian->getUuid()
            );

            return $this->redirectToRoute(
                'app_veterinarian_index',
                [],
                Response::HTTP_SEE_OTHER
            );
        }

        return $this->render('veterinarian/edit.html.twig', [
            'veterinarian' => $veterinarian,
            'form' => $form,
        ]);
    }

    #[Route('/{uuid}', name: 'app_veterinarian_delete', methods: ['POST'])]
    public function delete(string $uuid, Request $request): Response
    {
        $veterinarian = $this->service->findByUuid($uuid);

        if ($this->isCsrfTokenValid(
            'delete' . $veterinarian->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $this->entityManager->remove($veterinarian);
            $this->entityManager->flush();

            $this->successMessage(
                'Cadastro de veterinário excluído com sucesso!'
            );
        }

        return $this->redirectToRoute(
            'app_veterinarian_index',
            [],
            Response::HTTP_SEE_OTHER
        );
    }

    private function successMessage(string $message, ?string $uuid = null)
    {
        if ($uuid) {
            $message = $message . ' ' .
                '<a class="alert-link" href="' .
                $this->generateUrl(
                    'app_veterinarian_show',
                    ['uuid' => $uuid]
                ) . '">Ver detalhes.</a>';
        }
        $this->addFlash('success', $message);
    }
}
