<?php

namespace App\Controller;

use App\Entity\Editeur;
use App\Entity\Game;
use App\Repository\EditeurRepository;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/editeurs')]
#[OA\Tag(name: 'Éditeurs')]
final class EditeurController extends AbstractController
{
    #[Route(name: 'app_editeur_index', methods: ['GET'])]
    #[OA\Get(summary: 'Liste des éditeurs')]
    #[OA\Response(
        response: 200,
        description: 'Tous les éditeurs',
        content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: new Model(type: Editeur::class, groups: ['editeur:read']))),
    )]
    public function index(EditeurRepository $editeurRepository): JsonResponse
    {
        return $this->json($editeurRepository->findAll(), 200, [], ['groups' => ['editeur:read']]);
    }

    #[Route('/{id}/games', name: 'app_editeur_games', methods: ['GET'])]
    #[OA\Get(summary: "Jeux d'un éditeur")]
    #[OA\Response(
        response: 200,
        description: "Les jeux de l'éditeur demandé",
        content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: new Model(type: Game::class, groups: ['game:read']))),
    )]
    #[OA\Response(response: 404, description: 'Aucun éditeur avec cet identifiant')]
    public function games(?Editeur $editeur): JsonResponse
    {
        if (!$editeur) {
            return $this->json(['erreur' => 'Éditeur non trouvé'], 404);
        }

        return $this->json($editeur->getGame(), 200, [], ['groups' => ['game:read']]);
    }
}