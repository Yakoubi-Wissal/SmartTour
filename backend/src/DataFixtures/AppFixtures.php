<?php

namespace App\DataFixtures;

use App\Entity\Guide;
use App\Entity\Message;
use App\Entity\Reservation;
use App\Entity\Review;
use App\Entity\Tour;
use App\Entity\Touriste;
use App\Entity\Utilisateur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Admin
        $admin = new Utilisateur();
        $admin->setEmail('admin@smarttour.tn');
        $admin->setNom('Admin');
        $admin->setPrenom('SmartTour');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // Guides
        $guides = [];
        for ($i = 0; $i < 5; $i++) {
            $guide = new Guide();
            $guide->setEmail("guide$i@smarttour.tn");
            $guide->setNom("GuideNom$i");
            $guide->setPrenom("GuidePrenom$i");
            $guide->setPassword($this->passwordHasher->hashPassword($guide, 'password'));
            $guide->setBiographie("Biography for guide $i");
            $guide->setNoteMoyenne(4.5);
            $manager->persist($guide);
            $guides[] = $guide;
        }

        // Touristes
        $touristes = [];
        for ($i = 0; $i < 20; $i++) {
            $touriste = new Touriste();
            $touriste->setEmail("touriste$i@smarttour.tn");
            $touriste->setNom("TouristeNom$i");
            $touriste->setPrenom("TouristePrenom$i");
            $touriste->setPassword($this->passwordHasher->hashPassword($touriste, 'password'));
            $manager->persist($touriste);
            $touristes[] = $touriste;
        }

        // Tours
        $villes = ['Tunis', 'Sousse', 'Djerba', 'Zaghouan', 'Matmata', 'Sidi Bou Said', 'Kairouan', 'Tozeur', 'Hammamet', 'Bizerte'];
        $tours = [];
        for ($i = 0; $i < 10; $i++) {
            $tour = new Tour();
            $tour->setTitre("Magnificent Tour in " . $villes[$i]);
            $tour->setDescription("Detailed description of the tour in " . $villes[$i]);
            $tour->setVille($villes[$i]);
            $tour->setPrix(100.0 + $i * 20);
            $tour->setDateDispo(new \DateTime('+1 month'));
            $tour->setNoteMoyenne(4.0);
            $tour->setGuide($guides[$i % 5]);
            $tour->setImages(['https://picsum.photos/seed/' . $i . '/800/600']);
            $manager->persist($tour);
            $tours[] = $tour;
        }

        // Reservations
        for ($i = 0; $i < 30; $i++) {
            $reservation = new Reservation();
            $reservation->setDateReservation(new \DateTime());
            $reservation->setStatu('Confirmée');
            $reservation->setTour($tours[$i % 10]);
            $reservation->setTouriste($touristes[$i % 20]);
            $manager->persist($reservation);
        }

        // Messages
        for ($i = 0; $i < 50; $i++) {
            $message = new Message();
            $message->setContenu("Hello, I am interested in your tour $i");
            $message->setDateEnvoi(new \DateTime());
            $sender = $touristes[$i % 20];
            $receiver = $guides[$i % 5];
            $message->setUtilisateur1($sender);
            $message->setUtilisateur2($receiver);
            $manager->persist($message);
        }

        // Reviews
        for ($i = 0; $i < 40; $i++) {
            $review = new Review();
            $review->setRating(5);
            $review->setComment("Excellent tour $i");
            $review->setTour($tours[$i % 10]);
            $review->setTouriste($touristes[$i % 20]);
            $manager->persist($review);
        }

        $manager->flush();
    }
}
