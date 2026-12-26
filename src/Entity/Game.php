<?php

namespace App\Entity;

use App\Repository\GameRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[ORM\Groups(['game:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[ORM\Groups(['game:read', 'game:write'])]
    private ?string $nom = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[ORM\Groups(['game:read', 'game:write'])]
    private ?string $prix = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[ORM\Groups(['game:read', 'game:write'])]
    private ?\DateTime $dateDeSortie = null;

    /**
     * @var Collection<int, Promotion>
     */
    #[ORM\ManyToOne(targetEntity: Promotion::class, inversedBy: 'Game')]
    #[ORM\Groups(['game:read', 'game:write'])]
    private ?Promotion $promotion = null;

    #[ORM\ManyToOne(inversedBy: 'game')]
    #[ORM\JoinColumn(nullable: false)]
    #[ORM\Groups(['game:read', 'game:write'])]
    private ?Editeur $editeur = null;

    public function __construct()
    {
        $this->promotion = null;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrix(): ?string
    {
        return $this->prix;
    }

    public function setPrix(?string $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getDateDeSortie(): ?\DateTime
    {
        return $this->dateDeSortie;
    }

    public function setDateDeSortie(\DateTime $dateDeSortie): static
    {
        $this->dateDeSortie = $dateDeSortie;

        return $this;
    }

    /**
     * @return Promotion|null
     */
    public function getPromotion(): ?Promotion
    {
        return $this->promotion;
    }

    public function setPromotion(?Promotion $promotion): static
    {
        $this->promotion = $promotion;

        return $this;
    }

    public function getEditeur(): ?Editeur
    {
        return $this->editeur;
    }

    public function setEditeur(?Editeur $editeur): static
    {
        $this->editeur = $editeur;

        return $this;
    }


}
