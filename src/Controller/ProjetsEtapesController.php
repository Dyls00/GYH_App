<?php

namespace App\Controller;

use App\Entity\ProjetsEtapes;
use App\Form\ProjetsEtapesType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\Persistence\ManagerRegistry;

#[Route('/projets/etapes')]
class ProjetsEtapesController extends AbstractController
{
    #[Route('/', name: 'projets_etapes_index', methods: ['GET'])]
    public function index(ManagerRegistry $doctrine): Response
    {
        $projetsEtapes = $doctrine->getRepository(ProjetsEtapes::class)->findAll();

        return $this->render('projets_etapes/index.html.twig', [
            'projets_etapes' => $projetsEtapes,
        ]);
    }

    #[Route('/new', name: 'projets_etapes_new', methods: ['GET','POST'])]
    public function new(Request $request, ManagerRegistry $doctrine): Response
    {
        $projetsEtape = new ProjetsEtapes();
        $form = $this->createForm(ProjetsEtapesType::class, $projetsEtape);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $doctrine->getManager();
            $entityManager->persist($projetsEtape);
            $entityManager->flush();

            return $this->redirectToRoute('projets_etapes_index');
        }

        return $this->render('projets_etapes/new.html.twig', [
            'projets_etape' => $projetsEtape,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'projets_etapes_show', methods: ['GET'])]
    public function show(ProjetsEtapes $projetsEtape): Response
    {
        return $this->render('projets_etapes/show.html.twig', [
            'projets_etape' => $projetsEtape,
        ]);
    }

    #[Route('/{id}/edit', name: 'projets_etapes_edit', methods: ['GET','POST'])]
    public function edit(Request $request, ProjetsEtapes $projetsEtape, ManagerRegistry $doctrine): Response
    {
        $form = $this->createForm(ProjetsEtapesType::class, $projetsEtape);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $doctrine->getManager()->flush();

            return $this->redirectToRoute('projets_etapes_index');
        }

        return $this->render('projets_etapes/edit.html.twig', [
            'projets_etape' => $projetsEtape,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'projets_etapes_delete', methods: ['DELETE'])]
    public function delete(Request $request, ProjetsEtapes $projetsEtape, ManagerRegistry $doctrine): Response
    {
        if ($this->isCsrfTokenValid('delete'.$projetsEtape->getId(), $request->request->get('_token'))) {
            $entityManager = $doctrine->getManager();
            $entityManager->remove($projetsEtape);
            $entityManager->flush();
        }

        return $this->redirectToRoute('projets_etapes_index');
    }
}
