<?php

namespace App\Controller;

use App\Entity\Pizza;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class FishPizzasController extends AbstractController
{
    #[Route('/fish/pizzas', name: 'app_fish_pizzas')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $pizzas = $entityManager->getRepository(Pizza::class)->findBy(['category' => 12]);
        return $this->render('fish_pizzas/index.html.twig', [
            'pizzas' => $pizzas,
        ]);
    }
} 