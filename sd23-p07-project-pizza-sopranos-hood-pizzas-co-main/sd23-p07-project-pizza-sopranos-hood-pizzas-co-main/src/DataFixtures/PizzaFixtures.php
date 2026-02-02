<?php

namespace App\DataFixtures;

use App\Entity\Pizza;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;

class PizzaFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{
    public function load(ObjectManager $manager): void
    {
        $pizzas = [
            // Meat Pizzas
            [
                'name' => 'BBQ Meatlovers pizza',
                'description' => 'BBQ saus, chorizo, ham (kalkoen), pepperoni, mozzarella, peterselie en knoflookolie op de rand.',
                'image' => 'images/BBQ_meat_lovers-7717.jpg',
                'price' => '19.99',
                'category' => CategoryFixtures::MEAT_CATEGORY_REFERENCE
            ],
            [
                'name' => 'Brooklyn Style pizza',
                'description' => 'Tomatensaus, 3 soorten kaas, mozzarella, cheddar, Goudse en pepperoni. Met knoflookolie op de rand van de pizza.',
                'image' => 'images/Brooklyn_Style-7712.jpg',
                'price' => '19.99',
                'category' => CategoryFixtures::MEAT_CATEGORY_REFERENCE
            ],
            [
                'name' => 'East Side Shoarma pizza',
                'description' => 'Tomatensaus, mozzarella, shoarma (100% kip), extra mozzarella. Met een swirl van knoflooksaus en knoflookolie op de rand.',
                'image' => 'images/East_side_shoarma-7719.jpg',
                'price' => '19.99',
                'category' => CategoryFixtures::MEAT_CATEGORY_REFERENCE
            ],
            [
                'name' => 'Double Pepperoni pizza',
                'description' => 'Tomatensaus, mozzarella, pepperoni, nog meer pepperoni en extra mozzarella. Met knoflookolie op de rand.',
                'image' => 'images/double_pepperoni-7720.jpg',
                'price' => '19.99',
                'category' => CategoryFixtures::MEAT_CATEGORY_REFERENCE
            ],
            [
                'name' => 'Salami',
                'description' => 'New Yorker Basic pizza met tomatensaus, mozzarella, runder salami en knoflookolie op de rand.',
                'image' => 'images/Brooklyn_Style-7712.jpg',
                'price' => '19.99',
                'category' => CategoryFixtures::MEAT_CATEGORY_REFERENCE
            ],
            [
                'name' => 'Downtown Döner pizza',
                'description' => 'Tomatensaus, mozzarella, rode ui, krokante döner (halal), knoflooksaus en knoflookolie op de rand. TIP! klik op aanpassen en voeg de sriracha swirl toe.',
                'image' => 'images/doner-9540.jpg',
                'price' => '19.99',
                'category' => CategoryFixtures::MEAT_CATEGORY_REFERENCE
            ],
            [
                'name' => 'Mexican Hot & Spicy pizza',
                'description' => 'Tomatensaus, mozzarella, jalapeño peper, pepperoni, rode ui en paprika. Met knoflookolie op de rand.',
                'image' => 'images/mexican_hot__spicey-7726.jpg',
                'price' => '19.99',
                'category' => CategoryFixtures::MEAT_CATEGORY_REFERENCE
            ],
            // Veggie Pizzas
            [
                'name' => 'Caprese pizza',
                'description' => 'Tomatensaus, mozzarella, cherry tomaat, buffel mozzarella, swirl van pesto en knoflookolie op de rand.',
                'image' => '/images/Caprese-9592.png',
                'price' => '15.99',
                'category' => CategoryFixtures::VEGGIE_CATEGORY_REFERENCE
            ],
            [
                'name' => 'Zwarte Truffel pizza',
                'description' => 'Tomatensaus, mozzarella, champignons, parmezaan flakes, truffeltapenade, peterselie en knoflookolie op de rand.',
                'image' => '/images/Zwarte_Truffel_-9591.png',
                'price' => '18.99',
                'category' => CategoryFixtures::VEGGIE_CATEGORY_REFERENCE
            ],
            [
                'name' => 'Margherita pizza',
                'description' => 'Tomatensaus, mozzarella en met knoflookolie op de rand van de pizza. Tip! Ook lekker met oregano.',
                'image' => '/images/Margherita-9585.png',
                'price' => '19.99',
                'category' => CategoryFixtures::VEGGIE_CATEGORY_REFERENCE
            ],
            [
                'name' => '4 Cheese pizza',
                'description' => 'Crème fraîche, mozzarella, cheddar, Goudse kaas en gorgonzola en knoflookolie op de rand.',
                'image' => '/images/4_cheese_-9594.png',
                'price' => '15.99',
                'category' => CategoryFixtures::VEGGIE_CATEGORY_REFERENCE
            ],
            [
                'name' => 'Californian Veggie pizza',
                'description' => 'Tomatensaus, mozzarella, rode ui, paprika, champignons, olijven en extra mozzarella. Met knoflookolie op de rand.',
                'image' => '/images/Californian_Veggie_Pizza_-9614.png',
                'price' => '17.50',
                'category' => CategoryFixtures::VEGGIE_CATEGORY_REFERENCE
            ],
            // Fish Pizzas
            [
                'name' => 'Tuna Treat pizza',
                'description' => 'Tomatensaus, mozzarella, tonijn, groene olijven, rode ui en knoflookolie op de rand.',
                'image' => '/images/Tuna_Treat_pizza_-9618.png',
                'price' => '15.95',
                'category' => CategoryFixtures::FISH_CATEGORY_REFERENCE
            ],
        ];

        foreach ($pizzas as $pizzaData) {
            $pizza = new Pizza();
            $pizza->setName($pizzaData['name']);
            $pizza->setDescription($pizzaData['description']);
            $pizza->setImage($pizzaData['image']);
            $pizza->setPrice($pizzaData['price']);
            $pizza->setCategory($this->getReference($pizzaData['category']));
            $manager->persist($pizza);
        }

        $manager->flush();
    }

    public function getDependencies()
    {
        return [
            CategoryFixtures::class,
        ];
    }

    public static function getGroups(): array
    {
        return ['PizzaFixtures'];
    }
} 