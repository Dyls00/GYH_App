<?php

namespace App\Controller;

use App\Entity\Etapes;
use App\Form\EtapesType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\Persistence\ManagerRegistry;

#[Route('/etapes')]
class EtapesController extends AbstractController
{
    #[Route('/', name: 'etapes_index', methods: ['GET'])]
    public function index(ManagerRegistry $doctrine): Response
    {
        $etapes = $doctrine->getRepository(Etapes::class)->findAll();

        return $this->render('etapes/index.html.twig', [
            'etapes' => $etapes,
        ]);
    }

    #[Route('/new', name: 'etapes_new', methods: ['GET','POST'])]
    public function new(Request $request, ManagerRegistry $doctrine): Response
    {
        $etape = new Etapes();
        $form = $this->createForm(EtapesType::class, $etape);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $doctrine->getManager();
            $entityManager->persist($etape);
            $entityManager->flush();

            return $this->redirectToRoute('etapes_index');
        }

        return $this->render('etapes/new.html.twig', [
            'etape' => $etape,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'etapes_show', methods: ['GET'])]
    public function show(Etapes $etape): Response
    {
        return $this->render('etapes/show.html.twig', [
            'etape' => $etape,
        ]);
    }

    #[Route('/{id}/edit', name: 'etapes_edit', methods: ['GET','POST'])]
    public function edit(Request $request, Etapes $etape, ManagerRegistry $doctrine): Response
    {
        $form = $this->createForm(EtapesType::class, $etape);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $doctrine->getManager()->flush();

            return $this->redirectToRoute('etapes_index');
        }

        return $this->render('etapes/edit.html.twig', [
            'etape' => $etape,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'etapes_delete', methods: ['DELETE'])]
    public function delete(Request $request, Etapes $etape, ManagerRegistry $doctrine): Response
    {
        if ($this->isCsrfTokenValid('delete'.$etape->getId(), $request->request->get('_token'))) {
            $entityManager = $doctrine->getManager();
            $entityManager->remove($etape);
            $entityManager->flush();
        }

        return $this->redirectToRoute('etapes_index');
    }
}
