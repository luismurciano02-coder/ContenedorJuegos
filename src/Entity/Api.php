<?php

namespace App\Entity;

use App\Repository\ApiRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ApiRepository::class)]
class Api
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column(length: 255)]
    private ?string $genero = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\OneToMany(targetEntity: User::class, mappedBy: 'partida')]
    private Collection $users;

    /**
     * @var Collection<int, Juego>
     */
    #[ORM\OneToMany(targetEntity: Juego::class, mappedBy: 'aplicacion')]
    private Collection $pertenece;

    public function __construct()
    {
        $this->users = new ArrayCollection();
        $this->pertenece = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getGenero(): ?string
    {
        return $this->genero;
    }

    public function setGenero(string $genero): static
    {
        $this->genero = $genero;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function addUser(User $user): static
    {
        if (!$this->users->contains($user)) {
            $this->users->add($user);
            $user->setPartida($this);
        }

        return $this;
    }

    public function removeUser(User $user): static
    {
        if ($this->users->removeElement($user)) {
            // set the owning side to null (unless already changed)
            if ($user->getPartida() === $this) {
                $user->setPartida(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Juego>
     */
    public function getPertenece(): Collection
    {
        return $this->pertenece;
    }

    public function addPertenece(Juego $pertenece): static
    {
        if (!$this->pertenece->contains($pertenece)) {
            $this->pertenece->add($pertenece);
            $pertenece->setAplicacion($this);
        }

        return $this;
    }

    public function removePertenece(Juego $pertenece): static
    {
        if ($this->pertenece->removeElement($pertenece)) {
            // set the owning side to null (unless already changed)
            if ($pertenece->getAplicacion() === $this) {
                $pertenece->setAplicacion(null);
            }
        }

        return $this;
    }
}
