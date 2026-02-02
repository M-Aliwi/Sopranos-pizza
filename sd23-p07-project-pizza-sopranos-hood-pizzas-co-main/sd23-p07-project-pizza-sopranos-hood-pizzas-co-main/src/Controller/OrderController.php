<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Pizza;
use App\Entity\PizzaSize;
use App\Form\OrderType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/order')]
class OrderController extends AbstractController
{
    #[Route('/', name: 'app_order')]
    public function index(Request $request, EntityManagerInterface $entityManager, SessionInterface $session): Response
    {
        $order = new Order();
        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $cart = $session->get('cart', []);
            $total = 0;
            
            foreach ($cart as $item) {
                // Get fresh references to the pizza and size from the database
                $pizza = $entityManager->getRepository(Pizza::class)->find($item['pizza']->getId());
                $size = $entityManager->getRepository(PizzaSize::class)->find($item['size']->getId());
                
                $orderItem = new OrderItem();
                $orderItem->setOrder($order);
                $orderItem->setPizza($pizza);
                $orderItem->setSize($size);
                $orderItem->setQuantity($item['quantity']);
                $orderItem->setPrice($pizza->getPrice() * $size->getPriceMultiplier());
                $entityManager->persist($orderItem);
                $total += $orderItem->getSubtotal();
            }

            $order->setTotal($total);
            $order->setUser($this->getUser());
            $entityManager->persist($order);
            $entityManager->flush();

            $session->remove('cart');
            $this->addFlash('success', 'Your order has been placed successfully!');

            return $this->redirectToRoute('app_home');
        }

        // Calculate total for the order summary
        $cart = $session->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['pizza']->getPrice() * $item['size']->getPriceMultiplier() * $item['quantity'];
        }

        return $this->render('order/index.html.twig', [
            'form' => $form,
            'total' => $total
        ]);
    }

    #[Route('/add-to-cart/{id}', name: 'app_add_to_cart')]
    public function addToCart(Request $request, Pizza $pizza, EntityManagerInterface $entityManager, SessionInterface $session): Response
    {
        // Get the selected size from the request
        $sizeId = $request->request->get('size');
        if (!$sizeId) {
            $this->addFlash('error', 'Please select a pizza size.');
            return $this->redirectToRoute('app_pizza_detail', ['id' => $pizza->getId()]);
        }

        // Get the size entity
        $size = $entityManager->getRepository(PizzaSize::class)->find($sizeId);
        if (!$size) {
            $this->addFlash('error', 'Invalid pizza size selected.');
            return $this->redirectToRoute('app_pizza_detail', ['id' => $pizza->getId()]);
        }

        // Ensure the pizza is properly loaded with its category
        $pizza = $entityManager->getRepository(Pizza::class)->find($pizza->getId());
        
        $cart = $session->get('cart', []);
        
        // Check if pizza with same size already exists in cart
        $found = false;
        foreach ($cart as &$item) {
            if ($item['pizza']->getId() === $pizza->getId() && $item['size']->getId() === $size->getId()) {
                $item['quantity']++;
                $item['subtotal'] = $item['pizza']->getPrice() * $item['size']->getPriceMultiplier() * $item['quantity'];
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $cart[] = [
                'pizza' => $pizza,
                'size' => $size,
                'quantity' => 1,
                'subtotal' => $pizza->getPrice() * $size->getPriceMultiplier()
            ];
        }
        
        $session->set('cart', $cart);
        $this->addFlash('success', 'Pizza added to cart!');
        
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/remove-from-cart/{id}', name: 'app_remove_from_cart')]
    public function removeFromCart(Pizza $pizza, Request $request, SessionInterface $session): Response
    {
        $sizeId = $request->query->get('size');
        $cart = $session->get('cart', []);
        
        foreach ($cart as $key => $item) {
            if ($item['pizza']->getId() === $pizza->getId() && $item['size']->getId() == $sizeId) {
                unset($cart[$key]);
                break;
            }
        }
        
        // Reindex the array to ensure proper array structure
        $cart = array_values($cart);
        $session->set('cart', $cart);
        
        $this->addFlash('success', 'Pizza removed from cart!');
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart', name: 'app_cart')]
    public function cart(SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);
        $total = 0;
        $updatedCart = [];
        
        // Ensure cart items have the correct structure
        foreach ($cart as $item) {
            $subtotal = $item['pizza']->getPrice() * $item['size']->getPriceMultiplier() * $item['quantity'];
            $updatedCart[] = [
                'pizza' => $item['pizza'],
                'size' => $item['size'],
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal
            ];
            $total += $subtotal;
        }
        
        // Update the session with the modified cart
        $session->set('cart', $updatedCart);
        
        return $this->render('order/cart.html.twig', [
            'cart' => $updatedCart,
            'total' => $total
        ]);
    }
}
