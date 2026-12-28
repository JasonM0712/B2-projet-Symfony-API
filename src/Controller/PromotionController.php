<?php

namespace App\Controller;

use App\Entity\Game;
use App\Entity\Promotion;
use App\Repository\PromotionRepository;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/promotions')]
#[OA\Tag(name: 'Promotions')]
final class PromotionController extends AbstractController
{
    #[Route(name: 'app_promotion_index', methods: ['GET'])]
    #[OA\Get(summary: 'Liste des promotions')]
    #[OA\Response(
        response: 200,
        description: 'Toutes les promotions, en pourcentage',
        content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: new Model(type: Promotion::class, groups: ['promotion:read']))),
    )]
    public function index(PromotionRepository $promotionRepository): JsonResponse
    {
        return $this->json($promotionRepository->findAll(), 200, [], ['groups' => ['promotion:read']]);
    }

    #[Route('/{id}/games', name: 'app_promotion_games', methods: ['GET'])]
    #[OA\Get(summary: "Jeux d'une promotion")]
    #[OA\Response(
        response: 200,
        description: "Les jeux qui ont cette promotion",
        content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: new Model(type: Game::class, groups: ['game:read']))),
    )]
    #[OA\Response(response: 404, description: 'Aucune promotion avec cet identifiant')]
    public function games(?Promotion $promotion): JsonResponse
    {
        if (!$promotion) {
            return $this->json(['erreur' => 'Promotion non trouvée'], 404);
        }

        return $this->json($promotion->getGame(), 200, [], ['groups' => ['game:read']]);
    }
}