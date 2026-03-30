<?php

namespace App\Controller\Admin;

use App\Entity\Guide;
use App\Entity\Reservation;
use App\Entity\Tour;
use App\Entity\Touriste;
use App\Entity\Utilisateur;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractDashboardController
{
    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('SmartTour Admin');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa ' . 'fa-home');
        yield MenuItem::linkToCrud('Users', 'fas ' . 'fa-user', Utilisateur::class);
        yield MenuItem::linkToCrud('Guides', 'fas ' . 'fa-user-tie', Guide::class);
        yield MenuItem::linkToCrud('Tourists', 'fas ' . 'fa-users', Touriste::class);
        yield MenuItem::linkToCrud('Tours', 'fas ' . 'fa-map-marked-alt', Tour::class);
        yield MenuItem::linkToCrud('Reservations', 'fas ' . 'fa-calendar-check', Reservation::class);
    }
}
