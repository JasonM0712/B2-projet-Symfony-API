<?php

namespace App\Controller;

use App\Entity\Editeur;
use App\Repository\EditeurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/editeurs')]
final class EditeurController extends AbstractController
{
    #[Route(name: 'app_editeur_index', methods: ['GET'])]
    public function index(EditeurRepository $editeurRepository): JsonResponse
    {
        return $this->json($editeurRepository->findAll(), 200, [], ['groups' => ['editeur:read']]);
    }

    #[Route('/{id}/games', name: 'app_editeur_games', methods: ['GET'])]
    public function games(?Editeur $editeur): JsonResponse
    {
        if (!$editeur) {
            return $this->json(['erreur' => 'Éditeur non trouvé'], 404);
        }

        return $this->json($editeur->getGame(), 200, [], ['groups' => ['game:read']]);
    }
}