<?php

namespace App\Entity;

use App\Repository\RankingRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RankingRepository::class)]
class Ranking
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $posicion = null;

    #[ORM\Column(length: 150)]
    private ?string $nombre = null;

    #[ORM\Column]
    private ?int $puntos = null;

    #[ORM\Column(length: 150)]
    private ?string $nombreJuego = null;

    #[ORM\ManyToOne(inversedBy: 'posicion')]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'rankings')]
    private ?Juego $contiene = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPosicion(): ?int
    {
        return $this->posicion;
    }

    public function setPosicion(int $posicion): static
    {
        $this->posicion = $posicion;

        return $this;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getPuntos(): ?int
    {
        return $this->puntos;
    }

    public function setPuntos(int $puntos): static
    {
        $this->puntos = $puntos;

        return $this;
    }

    public function getNombreJuego(): ?string
    {
        return $this->nombreJuego;
    }

    public function setNombreJuego(string $nombreJuego): static
    {
        $this->nombreJuego = $nombreJuego;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getContiene(): ?Juego
    {
        return $this->contiene;
    }

    public function setContiene(?Juego $contiene): static
    {
        $this->contiene = $contiene;

        return $this;
    }
}
