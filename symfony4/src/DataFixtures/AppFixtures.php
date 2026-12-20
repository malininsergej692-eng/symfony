<?php

namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\Warehouse;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Создаём склады, на которые будут ссылаться примерные товары.
        $central = (new Warehouse())
            ->setName('Центральный склад')
            ->setAddress('Москва, ул. Складская, 1');
        $manager->persist($central);

        $regional = (new Warehouse())
            ->setName('Северный склад')
            ->setAddress('Санкт-Петербург, Промышленная, 12');
        $manager->persist($regional);

        // Примеры товаров привязаны к разным складам.
        $manager->persist((new Product())
            ->setName('Клавиатура')
            ->setDescription('Проводная клавиатура для офиса.')
            ->setPrice('2490.00')
            ->setWeight('0.720')
            ->setWarehouse($central));

        $manager->persist((new Product())
            ->setName('Монитор')
            ->setDescription('Монитор с диагональю 24 дюйма.')
            ->setPrice('15990.00')
            ->setWeight('4.300')
            ->setWarehouse($regional));

        $manager->flush();
    }
}
