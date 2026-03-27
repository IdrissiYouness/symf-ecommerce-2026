<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ShopFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $catalog = [
            'Electronics' => [
                [
                    'name' => 'Wireless Headphones',
                    'description' => 'Comfortable over-ear wireless headphones with clear sound and long battery life.',
                    'price' => 79.99,
                ],
                [
                    'name' => 'Bluetooth Speaker',
                    'description' => 'Portable speaker with deep bass and stable Bluetooth connectivity.',
                    'price' => 59.99,
                ],
                [
                    'name' => 'Wireless Mouse',
                    'description' => 'Ergonomic wireless mouse suitable for daily work and study.',
                    'price' => 29.99,
                ],
            ],
            'Fashion' => [
                [
                    'name' => 'Classic Leather Jacket',
                    'description' => 'Stylish leather jacket for everyday wear.',
                    'price' => 149.99,
                ],
                [
                    'name' => 'Basic White T-Shirt',
                    'description' => 'Soft cotton t-shirt with a regular fit.',
                    'price' => 19.99,
                ],
                [
                    'name' => 'Slim Fit Jeans',
                    'description' => 'Comfortable slim fit jeans with modern design.',
                    'price' => 49.99,
                ],
            ],
            'Home & Garden' => [
                [
                    'name' => 'Smart Plant Sensor',
                    'description' => 'Monitors moisture and light to help keep your plants healthy.',
                    'price' => 34.99,
                ],
                [
                    'name' => 'Ceramic Vase',
                    'description' => 'Minimalist vase for modern home decoration.',
                    'price' => 24.99,
                ],
                [
                    'name' => 'LED Desk Lamp',
                    'description' => 'Adjustable brightness desk lamp for office or bedside.',
                    'price' => 39.99,
                ],
            ],
        ];

        foreach ($catalog as $categoryName => $productsData) {
            $category = new Category();
            $category->setName($categoryName);
            $manager->persist($category);

            foreach ($productsData as $data) {
                $product = new Product();
                $product
                    ->setName($data['name'])
                    ->setDescription($data['description'])
                    ->setPrice((float) $data['price'])
                    ->setCategory($category);

                $manager->persist($product);
            }
        }

        $manager->flush();
    }
}