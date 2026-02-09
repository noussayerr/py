<?php
// src/Entity/Athlete.php

namespace App\Entity;

use App\Repository\AthleteRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AthleteRepository::class)]
class Athlete extends User
{
    #[ORM\Column]
    #[Assert\NotBlank(message: "L'âge est obligatoire")]
    #[Assert\Range(min: 10, max: 70)]
    private ?int $age = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: "Le niveau est obligatoire")]
    #[Assert\Choice(choices: ['débutant', 'intermédiaire', 'avancé', 'professionnel'], message: "Le niveau n'est pas valide")]
    private ?string $niveau = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Le poids est obligatoire")]
    #[Assert\Range(min: 30, max: 200)]
    private ?float $poids = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "La taille est obligatoire")]
    #[Assert\Range(min: 1.2, max: 2.5)]
    private ?float $taille = null;

    public function __construct()
    {
        parent::__construct();
        $this->setRoles(['ROLE_ATHLETE']);
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(int $age): static
    {
        $this->age = $age;

        return $this;
    }

    public function getNiveau(): ?string
    {
        return $this->niveau;
    }

    public function setNiveau(string $niveau): static
    {
        $this->niveau = $niveau;

        return $this;
    }

    public function getPoids(): ?float
    {
        return $this->poids;
    }

    public function setPoids(float $poids): static
    {
        $this->poids = $poids;

        return $this;
    }

    public function getTaille(): ?float
    {
        return $this->taille;
    }

    public function setTaille(float $taille): static
    {
        $this->taille = $taille;

        return $this;
    }

    public function getIMC(): ?float
    {
        if ($this->taille > 0) {
            return round($this->poids / ($this->taille * $this->taille), 2);
        }
        return null;
    }
}