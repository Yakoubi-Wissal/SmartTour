<?php

namespace App\Tests\Functional;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Touriste;
use App\Entity\Tour;
use App\Entity\Guide;

class ReservationTest extends ApiTestCase
{
    public function testCreateReservation(): void
    {
        $client = static::createClient();
        $container = self::getContainer();
        $em = $container->get('doctrine')->getManager();

        // Clean up previous test data if any
        $em->createQuery('DELETE FROM App\Entity\Reservation')->execute();
        $em->createQuery('DELETE FROM App\Entity\Tour')->execute();
        $em->createQuery('DELETE FROM App\Entity\Utilisateur')->execute();

        // 1. Create a Tourist
        $touriste = new Touriste();
        $touriste->setEmail('test_tourist@example.com');
        $touriste->setNom('Test');
        $touriste->setPrenom('Tourist');
        $touriste->setPassword($container->get('security.password_hasher')->hashPassword($touriste, 'password'));
        $em->persist($touriste);

        // 2. Create a Guide
        $guide = new Guide();
        $guide->setEmail('test_guide@example.com');
        $guide->setNom('Test');
        $guide->setPrenom('Guide');
        $guide->setPassword($container->get('security.password_hasher')->hashPassword($guide, 'password'));
        $em->persist($guide);

        // 3. Create a Tour
        $tour = new Tour();
        $tour->setTitre('Test Tour');
        $tour->setDescription('Description');
        $tour->setVille('Tunis');
        $tour->setPrix(100.0);
        $tour->setDateDispo(new \DateTime('+1 month'));
        $tour->setGuide($guide);
        $em->persist($tour);

        $em->flush();

        // 4. Authenticate
        $response = $client->request('POST', '/api/login_check', [
            'json' => [
                'username' => 'test_tourist@example.com',
                'password' => 'password',
            ],
        ]);
        $this->assertResponseIsSuccessful();
        $data = $response->toArray();
        $token = $data['token'];

        // 5. Create Reservation
        $client->request('POST', '/api/reservations', [
            'auth_bearer' => $token,
            'headers' => ['Content-Type' => 'application/ld+json'],
            'json' => [
                'Tour' => '/api/tours/' . $tour->getId(),
            ],
        ]);

        $this->assertResponseStatusCodeSame(201);
        $this->assertJsonContains([
            'statu' => 'En attente',
        ]);
    }
}
