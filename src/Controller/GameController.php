<?php

namespace App\Controller;

use App\Entity\Game;
use App\Repository\EditeurRepository;
use App\Repository\PromotionRepository;
use App\Repository\GameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Exception\JsonException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Serializer\Exception\NotNormalizableValueException;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/games')]
#[OA\Tag(name: 'Jeux')]
final class GameController extends AbstractController
{
    #[Route(name: 'app_game_index', methods: ['GET'])]
    #[OA\Get(summary: 'Liste des jeux')]
    #[OA\Response(
        response: 200,
        description: 'Tous les jeux, avec leur éditeur et leur promotion',
        content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: new Model(type: Game::class, groups: ['game:read']))),
    )]
    public function index(GameRepository $gameRepository): Response
    {
        return $this->json($gameRepository->findAll(), 200, [],
            ['groups' => ['game:read']]
        );
    }

    #[Route(name: 'app_game_new', methods: ['POST'])]
    #[OA\Post(summary: 'Créer un jeu')]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            // prix et promotionId sont facultatifs
            required: ['nom', 'dateDeSortie', 'editeurId'],
            properties: [
                new OA\Property(property: 'nom', type: 'string', maxLength: 255, example: 'Animal Crossing'),
                new OA\Property(property: 'prix', type: 'string', nullable: true, example: '44.99'),
                new OA\Property(property: 'dateDeSortie', type: 'string', format: 'date', example: '2020-03-20'),
                new OA\Property(property: 'editeurId', type: 'integer', example: 1),
                new OA\Property(property: 'promotionId', type: 'integer', nullable: true, example: 1),
            ],
        ),
    )]
    #[OA\Response(response: 201, description: 'Jeu créé', content: new Model(type: Game::class, groups: ['game:read']))]
    #[OA\Response(response: 400, description: 'JSON illisible ou valeur du mauvais type')]
    #[OA\Response(response: 401, description: 'Jeton absent ou invalide')]
    #[OA\Response(response: 422, description: 'Données invalides (nom vide, prix négatif, éditeur ou promotion inconnus)')]
    #[Security(name: 'jeton')]
    public function new(Request $request, EditeurRepository $EditeurRepository, PromotionRepository $PromotionRepository, DenormalizerInterface $denormalizer, EntityManagerInterface $entityManager, ValidatorInterface $validator): JsonResponse
    {
        
        try {

            $data = $request->toArray();
            $game = $denormalizer->denormalize($data, Game::class, null, ['groups' => ['game:write']]);

        } catch (JsonException | NotNormalizableValueException $e) {
            return $this->json(['erreur' => 'Données invalides'], 400);
        }

        $editeur = $EditeurRepository->find($data['editeurId'] ?? 0); 
        if(!$editeur){
            return $this->json(['erreur' => 'Éditeur n\'existe pas'], 422);
        }

        $game->setEditeur($editeur);

        if (isset($data['promotionId'])) {
            $promotion = $PromotionRepository->find($data['promotionId']);
            if(!$promotion){
                return $this->json(['erreur' => 'Promotion n\'existe pas'], 422);
            }
            $game->setPromotion($promotion);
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
    #[OA\Get(summary: "Détail d'un jeu")]
    #[OA\Response(response: 200, description: 'Le jeu demandé', content: new Model(type: Game::class, groups: ['game:read']))]
    #[OA\Response(response: 404, description: 'Aucun jeu avec cet identifiant')]
    public function show(?Game $game): Response
    {
        if (!$game) {
            return $this->json(['erreur' => 'Jeu non trouvé'], 404);
        }

        return $this->json($game, 200, [], ['groups' => ['game:read']]);
    }

    #[Route('/{id}', name: 'app_game_edit', requirements: ['id' => '\d+'], methods: ['PUT'])]
    #[OA\Put(
        summary: 'Modifier un jeu',
        description: 'Aucun champ obligatoire : seuls les champs envoyés sont modifiés, les autres ne changent pas.',
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'nom', type: 'string', maxLength: 255, example: 'Animal Crossing'),
                new OA\Property(property: 'prix', type: 'string', nullable: true, example: '44.99'),
                new OA\Property(property: 'dateDeSortie', type: 'string', format: 'date', example: '2020-03-20'),
                new OA\Property(property: 'editeurId', type: 'integer', example: 1),
                new OA\Property(property: 'promotionId', type: 'integer', nullable: true, example: 1),
            ],
            // On n'envoie que le prix pour montrer que le reste ne change pas
            example: ['prix' => '39.99'],
        ),
    )]
    #[OA\Response(response: 200, description: 'Jeu modifié', content: new Model(type: Game::class, groups: ['game:read']))]
    #[OA\Response(response: 400, description: 'JSON illisible ou valeur du mauvais type')]
    #[OA\Response(response: 401, description: 'Jeton absent ou invalide')]
    #[OA\Response(response: 404, description: 'Aucun jeu avec cet identifiant')]
    #[OA\Response(response: 422, description: 'Données invalides (nom vide, prix négatif, éditeur ou promotion inconnus)')]
    #[Security(name: 'jeton')]
    public function edit(Request $request, PromotionRepository $PromotionRepository, EditeurRepository $EditeurRepository, ValidatorInterface $validator, DenormalizerInterface $denormalizer, GameRepository $gameRepository, ?Game $game, EntityManagerInterface $entityManager): JsonResponse
    {

        if (!$game) {
            return $this->json(['erreur' => 'Jeu non trouvé'], 404);
        }

        try {
            $data = $request->toArray(); 
            $denormalizer->denormalize($data, Game::class, null, ['groups' => ['game:write'], AbstractNormalizer::OBJECT_TO_POPULATE => $game]);
        } catch (JsonException | NotNormalizableValueException $e) {
            return $this->json(['erreur' => 'Données invalides'], 400);
        }

        if(isset($data['editeurId'])){
            $editeur = $EditeurRepository->find($data['editeurId']);
            if(!$editeur){
                return $this->json(['erreur' => 'Éditeur n\'existe pas'], 422);
            }
            $game->setEditeur($editeur);
        }
        
        if(isset($data['promotionId'])){
            $promotion = $PromotionRepository->find($data['promotionId']);
            if(!$promotion){
                return $this->json(['erreur' => 'Promotion n\'existe pas'], 422);
            }
            $game->setPromotion($promotion);
        }

        $erreur = $validator->validate($game);

        if (count($erreur) > 0) {
            return $this->json(['erreur' => (string) $erreur], 422);
        }

        $entityManager->flush();

        return $this->json($game, 200, [], ['groups' => ['game:read']]);
    }

    #[Route('/{id}', name: 'app_game_delete', methods: ['DELETE'])]
    #[OA\Delete(summary: 'Supprimer un jeu')]
    #[OA\Response(response: 204, description: 'Jeu supprimé')]
    #[OA\Response(response: 401, description: 'Jeton absent ou invalide')]
    #[OA\Response(response: 404, description: 'Aucun jeu avec cet identifiant')]
    #[Security(name: 'jeton')]
    public function delete(int $id, Request $request, ?Game $game, EntityManagerInterface $entityManager): JsonResponse
    {
        if (!$game){
            return $this->json(['erreur' => 'jeu non trouvé'], 404);
        }

        $entityManager->remove($game);
        $entityManager->flush();

        return new JsonResponse(null, 204);
    }
}
