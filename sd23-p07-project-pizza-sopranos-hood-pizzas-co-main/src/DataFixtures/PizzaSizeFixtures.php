<?php

namespace App\DataFixtures;

use App\Entity\PizzaSize;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;

class PizzaSizeFixtures extends Fixture implements FixtureGroupInterface
{
    public function load(ObjectManager $manager): void
    {
        $sizes = [
            [
                'name' => 'Small',
                'priceMultiplier' => 0.8,
                'diameter' => 25
            ],
            [
                'name' => 'Medium',
                'priceMultiplier' => 1.0,
                'diameter' => 30
            ],
            [
                'name' => 'Large',
                'priceMultiplier' => 1.2,
                'diameter' => 35
            ],
            [
                'name' => 'Extra Large',
                'priceMultiplier' => 1.4,
                'diameter' => 40
            ]
        ];

        foreach ($sizes as $sizeData) {
            $size = new PizzaSize();
            $size->setName($sizeData['name']);
            $size->setPriceMultiplier($sizeData['priceMultiplier']);
            $size->setDiameter($sizeData['diameter']);
            $manager->persist($size);
        }

        $manager->flush();
    }

    public static function getGroups(): array
    {
        return ['PizzaSizeFixtures'];
    }
} 