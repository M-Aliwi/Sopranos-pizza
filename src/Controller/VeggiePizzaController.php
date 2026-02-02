<?php

namespace App\Controller;

use App\Entity\Pizza;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class VeggiePizzaController extends AbstractController
{
    #[Route('/veggie/pizza', name: 'app_veggie_pizza')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $pizzas = $entityManager->getRepository(Pizza::class)->findBy(['category' => 11]);
        return $this->render('veggie_pizza/index.html.twig', [
            'pizzas' => $pizzas,
        ]);
    }
}
