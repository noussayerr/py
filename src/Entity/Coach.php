<?php
// src/Entity/Coach.php

namespace App\Entity;

use App\Repository\CoachRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CoachRepository::class)]
class Coach extends User
{
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: "La spécialité est obligatoire")]
    #[Assert\Length(min: 2, max: 100)]
    private ?string $specialite = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Les années d'expérience sont obligatoires")]
    #[Assert\Range(min: 0, max: 60)]
    private ?int $anneesExperience = null;

    public function __construct()
    {
        parent::__construct();
        $this->setRoles(['ROLE_COACH']);
    }

    public function getSpecialite(): ?string
    {
        return $this->specialite;
    }

    public function setSpecialite(string $specialite): static
    {
        $this->specialite = $specialite;

        return $this;
    }

    public function getAnneesExperience(): ?int
    {
        return $this->anneesExperience;
    }

    public function setAnneesExperience(int $anneesExperience): static
    {
        $this->anneesExperience = $anneesExperience;

        return $this;
    }
}