<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource; 
use App\Repository\GuideRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Symfony\Component\HttpFoundation\File\File;

#[ORM\Entity(repositoryClass: GuideRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['utilisateur:read']],
    denormalizationContext: ['groups' => ['utilisateur:write']],
    processor: \App\State\UserPasswordProcessor::class
)]
class Guide extends Utilisateur
{
    #[ORM\Column(nullable: true)]
    private ?float $note_moyenne = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['utilisateur:read', 'utilisateur:write'])]
    private ?string $biographie = null;

    /**
     * @var Collection<int, Tour>
     */
    #[ORM\OneToMany(targetEntity: Tour::class, mappedBy: 'guide')]
    private Collection $Tour;

    public function __construct()
    {
        parent::__construct();
        $this->Tour = new ArrayCollection();
        $this->setRoles(['ROLE_GUIDE']);
    }

    public function getNoteMoyenne(): ?float
    {
        return $this->note_moyenne;
    }

    public function setNoteMoyenne(float $note_moyenne): static
    {
        $this->note_moyenne = $note_moyenne;
        return $this;
    }

    public function getBiographie(): ?string
    {
        return $this->biographie;
    }

    public function setBiographie(string $biographie): static
    {
        $this->biographie = $biographie;
        return $this;
    }

    /**
     * @return Collection<int, Tour>
     */
    public function getTour(): Collection
    {
        return $this->Tour;
    }

    public function addTour(Tour $tour): static
    {
        if (!$this->Tour->contains($tour)) {
            $this->Tour->add($tour);
            $tour->setGuide($this);
        }

        return $this;
    }

    public function removeTour(Tour $tour): static
    {
        if ($this->Tour->removeElement($tour)) {
            if ($tour->getGuide() === $this) {
                $tour->setGuide(null);
            }
        }

        return $this;
    }
}
