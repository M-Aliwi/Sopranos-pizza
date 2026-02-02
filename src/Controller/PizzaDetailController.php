<?php

namespace App\Controller;

use App\Entity\Pizza;
use App\Entity\PizzaSize;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/pizza')]
class PizzaDetailController extends AbstractController
{
    #[Route('/{id}', name: 'app_pizza_detail')]
    public function index(Pizza $pizza, EntityManagerInterface $entityManager): Response
    {
        // Get all available pizza sizes
        $sizes = $entityManager->getRepository(PizzaSize::class)->findAll();
        
        return $this->render('pizza_detail/index.html.twig', [
            'pizza' => $pizza,
            'sizes' => $sizes
        ]);
    }
}




