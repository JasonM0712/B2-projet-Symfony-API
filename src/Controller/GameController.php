<?php

namespace App\Controller;

use App\Entity\Game;
use App\Form\GameType;
use App\Repository\EditeurRepository;
use App\Repository\GameRepository;
use App\Repository\PromotionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Exception\NotNormalizableValueException;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('api/games')]
final class GameController extends AbstractController
{
    #[Route(name: 'app_game_index', methods: ['GET'])]
    public function index(GameRepository $gameRepository): Response
    {
        return $this->json($gameRepository->findAll(), 200, [],
            ['groups' => ['game:read']]
        );
    }

    #[Route('/new', name: 'app_game_new', methods: ['POST'])]
    public function new(Request $request, DenormalizerInterface $denormalizer, EntityManagerInterface $entityManager, ValidatorInterface $validator): JsonResponse
    {
        
        try {
            
            $data = $request->toArray();
            $game = $denormalizer->denormalize($data, Game::class, null, ['groups' => ['game:write']]);

        } catch (NotNormalizableValueException $e) {
            return $this->json(['erreur' => 'Données invalides'], 400);
        }

        $erreur = $validator->validate($game);  

        if (count($erreur) > 0) {
            return $this->json(['erreur' => (string) $erreur], 422);
        }

        $entityManager->persist($game);
        $entityManager->flush();

        return $this->json($game, 201, [], ['groups' => ['game:read']]);
    }

    #[Route('/{id}', name: 'app_game_show', methods: ['GET'])]
    public function show(Game $game): Response
    {
        if (!$game) {
            return $this->json(['erreur' => 'Jeu non trouvé'], 404);
        }

        return $this->json($game, 200, [], ['groups' => ['game:read']]);
    }

    #[Route('/{id}/edit', name: 'app_game_edit', requirements: ['id' => '\d+'], methods: ['PUT'])]
    public function edit(Request $request, PromotionRepository $PromotionRepository, EditeurRepository $EditeurRepository, ValidatorInterface $validator, DenormalizerInterface $denormalizer, GameRepository $gameRepository, Game $game, EntityManagerInterface $entityManager): JsonResponse
    {
        $game = $gameRepository->find($game->getId());

        if (!$game) {
            return $this->json(['erreur' => 'Jeu non trouvé'], 404);
        }

        $data = $request->toArray();

        try { 
            $denormalizer->denormalize($data, Game::class, null, ['groups' => ['game:write'], AbstractNormalizer::OBJECT_TO_POPULATE => $game]);
        } catch (NotNormalizableValueException $e) {
            return $this->json(['erreur' => 'Données invalides'], 400);
        }

        if(isset($data['id'])){
            $game->setEditeur($EditeurRepository->find($data['id'] ?? 0));
        }
        
        if(isset($data['promotion_id'])){
            $game->setPromotion($PromotionRepository->find($data['promotion_id'] ?? 0));
        }

        $erreur = $validator->validate($game);

        if (count($erreur) > 0) {
            return $this->json(['erreur' => (string) $erreur], 422);
        }

        $entityManager->flush();

        return $this->json($game, 200, [], ['groups' => ['game:read']]);
    }

    #[Route('/{id}', name: 'app_game_delete', methods: ['DELETE'])]
    public function delete(int $id, Request $request, Game $game, EntityManagerInterface $entityManager): JsonResponse
    {
        if (!$game){
            return $this->json(['erreur' => 'jeu non trouvé'], 404);
        }

        $entityManager->remove($game);
        $entityManager->flush();

        return new JsonResponse(null, 204);
    }
}
