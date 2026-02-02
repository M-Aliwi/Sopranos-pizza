<?php

namespace App\Controller;

use App\Entity\Pizza;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MeatPizzasController extends AbstractController
{
    #[Route('/meat/pizzas', name: 'app_meat_pizzas')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $pizzas = $entityManager->getRepository(Pizza::class)->findBy(['category' => 10]);
        return $this->render('meat_pizzas/index.html.twig', [
            'pizzas' => $pizzas,
        ]);
    }
}
