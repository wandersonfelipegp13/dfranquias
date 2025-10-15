<?php

namespace App\Entity;

use App\Repository\FarmRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: FarmRepository::class)]
#[UniqueEntity(
    fields: ['name'],
    message: 'Este nome já está cadastrado!'
)]
#[ORM\HasLifecycleCallbacks]
class Farm
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 36)]
    private ?string $uuid = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'O nome da fazenda não deve estar em branco.')]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: 'O nome deve ter pelo menos {{ limit }} characteres.',
        maxMessage: 'O nome deve ter menos que {{ limit }} characteres.',
    )]
    private ?string $name = null;

    #[ORM\Column]
    #[Assert\Type('integer', message: 'O tamanho deve ser um número inteiro.')]
    #[Assert\NotNull(message: 'O tamanho não deve estar em branco.')]
    #[Assert\Positive(message: 'O tamanho deve ser um número positivo.')]
    private ?int $size = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotNull(message: 'O nome do responsável não deve estar ' .
        'em branco.')]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: 'O nome do responsável deve ter pelo menos ' .
            '{{ limit }} characteres.',
        maxMessage: 'O nome do responsável deve ter menos que ' .
            '{{ limit }} characteres.',
    )]
    private ?string $manager = null;

    /**
     * @var Collection<int, Veterinarian>
     */
    #[ORM\ManyToMany(targetEntity: Veterinarian::class, inversedBy: 'farms')]
    private Collection $veterinarians;

    /**
     * @var Collection<int, Cow>
     */
    #[ORM\OneToMany(targetEntity: Cow::class, mappedBy: 'farm')]
    private Collection $cows;

    public function __construct()
    {
        $this->veterinarians = new ArrayCollection();
        $this->cows = new ArrayCollection();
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

    public function getSize(): ?int
    {
        return $this->size;
    }

    public function setSize(?int $size): static
    {
        $this->size = $size;

        return $this;
    }

    public function getManager(): ?string
    {
        return $this->manager;
    }

    public function setManager(?string $manager): static
    {
        $this->manager = $manager;

        return $this;
    }

    /**
     * @return Collection<int, Veterinarian>
     */
    public function getVeterinarians(): Collection
    {
        return $this->veterinarians;
    }

    public function addVeterinarian(Veterinarian $veterinarian): static
    {

        $this->veterinarians->add($veterinarian);

        return $this;
    }

    public function removeVeterinarian(Veterinarian $veterinarian): static
    {
        $this->veterinarians->removeElement($veterinarian);

        return $this;
    }

    /**
     * @return Collection<int, Cow>
     */
    public function getCows(): Collection
    {
        return $this->cows;
    }

    public function addCow(Cow $cow): static
    {
        if (!$this->cows->contains($cow)) {
            $this->cows->add($cow);
            $cow->setFarm($this);
        }

        return $this;
    }

    public function removeCow(Cow $cow): static
    {
        if ($this->cows->removeElement($cow)) {
            // set the owning side to null (unless already changed)
            if ($cow->getFarm() === $this) {
                $cow->setFarm(null);
            }
        }

        return $this;
    }
}
