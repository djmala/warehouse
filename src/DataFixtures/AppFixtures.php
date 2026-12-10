<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\Warehouse;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $mainWarehouse = new Warehouse('Основной склад', 'ул. Центральная, 10');
        $secondWarehouse = new Warehouse('Второй склад', 'ул. Складская, 5');

        $manager->persist($mainWarehouse);
        $manager->persist($secondWarehouse);

        $manager->persist(new Product('Стол', 'Письменный стол', 5000, 15, $mainWarehouse));
        $manager->persist(new Product('Стул', 'Деревянный стул', 1500, 4, $mainWarehouse));

        $manager->flush();
    }
}
