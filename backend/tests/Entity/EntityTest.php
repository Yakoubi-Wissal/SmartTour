<?php

namespace App\Tests\Entity;

use App\Entity\Guide;
use App\Entity\Touriste;
use App\Entity\Utilisateur;
use PHPUnit\Framework\TestCase;

class EntityTest extends TestCase
{
    public function testUtilisateurRoles()
    {
        $user = new Utilisateur();
        $this->assertContains('ROLE_USER', $user->getRoles());
    }

    public function testGuideRoles()
    {
        $guide = new Guide();
        $this->assertContains('ROLE_GUIDE', $guide->getRoles());
        $this->assertContains('ROLE_USER', $guide->getRoles());
    }

    public function testTouristeRoles()
    {
        $touriste = new Touriste();
        $this->assertContains('ROLE_TOURISTE', $touriste->getRoles());
        $this->assertContains('ROLE_USER', $touriste->getRoles());
    }
}
