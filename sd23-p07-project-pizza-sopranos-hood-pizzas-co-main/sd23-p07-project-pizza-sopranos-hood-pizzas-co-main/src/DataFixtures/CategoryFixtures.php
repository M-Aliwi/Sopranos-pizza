<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;

class CategoryFixtures extends Fixture implements FixtureGroupInterface
{
    public const MEAT_CATEGORY_REFERENCE = 'meat-category';
    public const VEGGIE_CATEGORY_REFERENCE = 'veggie-category';
    public const FISH_CATEGORY_REFERENCE = 'fish-category';

    public function load(ObjectManager $manager): void
    {
        $categories = [
            [
                'name' => 'Meat Pizzas',
                'image' => '/images/meat-category.jpg',
                'reference' => self::MEAT_CATEGORY_REFERENCE
            ],
            [
                'name' => 'Veggie Pizzas',
                'image' => '/images/veggie-category.jpg',
                'reference' => self::VEGGIE_CATEGORY_REFERENCE
            ],
            [
                'name' => 'Fish Pizzas',
                'image' => '/images/fish-category.jpg',
                'reference' => self::FISH_CATEGORY_REFERENCE
            ]
        ];

        foreach ($categories as $categoryData) {
            $category = new Category();
            $category->setName($categoryData['name']);
            $category->setImage($categoryData['image']);
            $manager->persist($category);
            $this->addReference($categoryData['reference'], $category);
        }

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['CategoryFixtures'];
    }
} 