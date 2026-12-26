<?php

namespace App\Controller;

use App\Entity\Promotion;
use App\Repository\PromotionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/promotions')]
final class PromotionController extends AbstractController
{
    #[Route(name: 'app_promotion_index', methods: ['GET'])]
    public function index(PromotionRepository $promotionRepository): JsonResponse
    {
        return $this->json($promotionRepository->findAll(), 200, [], ['groups' => ['promotion:read']]);
    }

    #[Route('/{id}/games', name: 'app_promotion_games', methods: ['GET'])]
    public function games(?Promotion $promotion): JsonResponse
    {
        if (!$promotion) {
            return $this->json(['erreur' => 'Promotion non trouvée'], 404);
        }

        return $this->json($promotion->getGame(), 200, [], ['groups' => ['game:read']]);
    }
}