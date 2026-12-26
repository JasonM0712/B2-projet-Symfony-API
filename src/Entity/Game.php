<?php

namespace App\Entity;

use App\Repository\GameRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['game:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['game:read', 'game:write'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    private ?string $nom = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    #[Groups(['game:read', 'game:write'])]
    #[Assert\Type(type: 'numeric')]
    #[Assert\PositiveOrZero]
    private ?string $prix = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Groups(['game:read', 'game:write'])]
    #[Assert\NotNull]
    private ?\DateTime $dateDeSortie = null;

    /**
     * @var Collection<int, Promotion>
     */
    #[ORM\ManyToOne(targetEntity: Promotion::class, inversedBy: 'Game')]
    #[Groups(['game:read'])]
    private ?Promotion $promotion = null;

    #[ORM\ManyToOne(inversedBy: 'game')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['game:read'])]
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
