<?php

namespace App\Entity;

use App\Repository\TouristeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource; 

#[ApiResource(
    normalizationContext: ['groups' => ['utilisateur:read']],
    denormalizationContext: ['groups' => ['utilisateur:write']],
    processor: \App\State\UserPasswordProcessor::class
)]
#[ORM\Entity(repositoryClass: TouristeRepository::class)]
class Touriste extends Utilisateur
{
    /**
     * @var Collection<int, Reservation>
     */
    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'Touriste')]
    private Collection $reservations;

    public function __construct()
    {
        parent::__construct();
        $this->reservations = new ArrayCollection();
        $this->setRoles(['ROLE_TOURISTE']);
    }

    /**
     * @return Collection<int, Reservation>
     */
    public function getReservations(): Collection
    {
        return $this->reservations;
    }

    public function addReservation(Reservation $reservation): static
    {
        if (!$this->reservations->contains($reservation)) {
            $this->reservations->add($reservation);
            $reservation->setTouriste($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): static
    {
        if ($this->reservations->removeElement($reservation)) {
            // set the owning side to null (unless already changed)
            if ($reservation->getTouriste() === $this) {
                $reservation->setTouriste(null);
            }
        }

        return $this;
    }
}
