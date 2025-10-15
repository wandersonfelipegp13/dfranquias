<?php

namespace App\Entity;

use App\Repository\VeterinarianRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VeterinarianRepository::class)]
#[UniqueEntity(
    fields: ['crmv'],
    message: 'Este CRMV já está cadastrado!'
)]
#[ORM\HasLifecycleCallbacks]
class Veterinarian
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 36)]
    private ?string $uuid = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'O nome não deve estar em branco.')]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: 'O nome deve ter pelo menos {{ limit }} characteres',
        maxMessage: 'O nome deve ter menos que {{ limit }} characteres',
    )]
    private ?string $name = null;

    #[ORM\Column(length: 13, unique: true)]
    #[Assert\NotBlank(message: 'O CRMV não deve estar em branco.')]
    #[Assert\Length(
        min: 5,
        max: 13,
        minMessage: 'O CRMV deve ter pelo menos {{ limit }} characteres',
        maxMessage: 'O CRMV deve ter menos que {{ limit }} characteres',
    )]
    private ?string $crmv = null;

    /**
     * @var Collection<int, Farm>
     */
    #[ORM\ManyToMany(targetEntity: Farm::class, mappedBy: 'veterinarians')]
    private Collection $farms;

    public function __construct()
    {
        $this->farms = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUuid(): ?string
    {
        return $this->uuid;
    }

    #[ORM\PrePersist]
    public function generateUuid(): void
    {
        if (!$this->uuid) {
            $this->uuid = Uuid::v4()->toString();
        }
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getCrmv(): ?string
    {
        return $this->crmv;
    }

    public function setCrmv(?string $crmv): static
    {
        $this->crmv = $crmv;

        return $this;
    }

    /**
     * @return Collection<int, Farm>
     */
    public function getFarms(): Collection
    {
        return $this->farms;
    }

    public function addFarm(Farm $farm): static
    {
        if (!$this->farms->contains($farm)) {
            $this->farms->add($farm);
        }

        return $this;
    }

    public function removeFarm(Farm $farm): static
    {
        $this->farms->removeElement($farm);

        return $this;
    }
}
