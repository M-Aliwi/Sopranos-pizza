<?php

namespace App\Controller;

use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/orders')]
class OrderHistoryController extends AbstractController
{
    #[Route('/history', name: 'app_order_history')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        // Get all orders for the current user
        $orders = $entityManager->getRepository(Order::class)
            ->findBy(['user' => $this->getUser()], ['createdAt' => 'DESC']);

        return $this->render('order/history.html.twig', [
            'orders' => $orders
        ]);
    }

    #[Route('/{id}', name: 'app_order_detail')]
    public function show(Order $order): Response
    {
        // Check if the user owns this order
        if ($order->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You can only view your own orders.');
        }

        return $this->render('order/detail.html.twig', [
            'order' => $order
        ]);
    }
} 