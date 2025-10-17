<?php

namespace App\Entity;

use App\Repository\CowRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CowRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Cow
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 36)]
    private ?string $uuid = null;

    #[ORM\Column(length: 14)]
    #[Assert\NotBlank(message: 'O código da vaca não deve estar em branco.')]
    #[Assert\Length(
        min: 5,
        max: 14,
        minMessage: 'O código deve ter pelo menos {{ limit }} characteres.',
        maxMessage: 'O código deve ter menos que {{ limit }} characteres.',
    )]
    private ?string $code = null;

    #[ORM\Column]
    #[Assert\Type('float', message: 'A produção deve ser um número real.')]
    #[Assert\NotNull(
        message: 'A produção em litros não deve estar em branco.'
    )]
    #[Assert\PositiveOrZero(
        message: 'A produção em Litros deve ser maior ou igual a 0.'
    )]
    private ?float $weeklyMilkLiters = null;

    #[ORM\Column]
    #[Assert\NotNull(message: 'O peso não deve estar em branco.')]
    #[Assert\Positive(message: 'O peso deve ser positivo.')]
    private ?float $weight = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'A data de nascimento não deve estar em branco.')]
    #[Assert\LessThanOrEqual(
        'today',
        message: 'A data de nascimento não pode ser futura.'
    )]
    private ?\DateTime $birthDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $slaughterDate = null;

    #[ORM\ManyToOne(inversedBy: 'cows')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Farm $farm = null;

    #[ORM\Column]
    #[Assert\Type('float')]
    #[Assert\NotNull(message: 'O consumo de ração não deve estar em branco.')]
    #[Assert\Positive(message: 'O consumo de ração deve ser positivo.')]
    private ?float $feed = null;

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

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getWeeklyMilkLiters(): ?float
    {
        return $this->weeklyMilkLiters;
    }

    public function setWeeklyMilkLiters(?float $weeklyMilkLiters): static
    {
        $this->weeklyMilkLiters = $weeklyMilkLiters;

        return $this;
    }

    public function getWeight(): ?float
    {
        return $this->weight;
    }

    public function setWeight(?float $weight): static
    {
        $this->weight = $weight;

        return $this;
    }

    public function getBirthDate(): ?\DateTime
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTime $birthDate): static
    {
        $this->birthDate = $birthDate;

        return $this;
    }

    public function getSlaughterDate(): ?\DateTime
    {
        return $this->slaughterDate;
    }

    public function setSlaughterDate(?\DateTime $slaughterDate): static
    {
        $this->slaughterDate = $slaughterDate;

        return $this;
    }

    public function getFarm(): ?Farm
    {
        return $this->farm;
    }

    public function setFarm(?Farm $farm): static
    {
        $this->farm = $farm;

        return $this;
    }

    public function getFeed(): ?float
    {
        return $this->feed;
    }

    public function setFeed(?float $feed): static
    {
        $this->feed = $feed;

        return $this;
    }
}
