<?php

namespace App\Controller;

use App\Entity\Api;
use App\Form\ApiType;
use App\Repository\ApiRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
final class ApiController extends AbstractController
{
    #[Route(name: 'app_api_index', methods: ['GET'])]
    public function index(ApiRepository $apiRepository): Response
    {
        return $this->render('api/index.html.twig', [
            'apis' => $apiRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_api_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $api = new Api();
        $form = $this->createForm(ApiType::class, $api);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($api);
            $entityManager->flush();

            return $this->redirectToRoute('app_api_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('api/new.html.twig', [
            'api' => $api,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_api_show', methods: ['GET'])]
    public function show(Api $api): Response
    {
        return $this->render('api/show.html.twig', [
            'api' => $api,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_api_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Api $api, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ApiType::class, $api);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_api_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('api/edit.html.twig', [
            'api' => $api,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_api_delete', methods: ['POST'])]
    public function delete(Request $request, Api $api, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$api->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($api);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_api_index', [], Response::HTTP_SEE_OTHER);
    }
}
