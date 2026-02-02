<?php

namespace App\Controller;

use App\Entity\Pizza;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use http\Client\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AllPizzasController extends AbstractController
{
    #[Route('/all/pizzas', name: 'app_all_pizzas')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $pizzas = $entityManager->getRepository(Pizza::class)->findAll();
        return $this->render('all_pizzas/index.html.twig', [
            'controller_name' => 'AllPizzasController',
            'pizza' => $pizzas,
        ]);


    }
}
