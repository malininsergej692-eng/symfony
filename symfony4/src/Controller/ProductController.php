<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Warehouse;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ProductController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        // Загружаем товары и склады для главной страницы.
        return $this->render('product/index.html.twig', [
            'products' => $em->getRepository(Product::class)->findAll(),
            'warehouses' => $em->getRepository(Warehouse::class)->findAll(),
        ]);
    }

    #[Route('/products/new', name: 'app_product_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, ValidatorInterface $validator): Response
    {
        // При GET показываем пустую форму, при POST заполняем товар данными формы.
        $product = new Product();
        $errors = [];

        if ($request->isMethod('POST')) {
            $product->setName(trim((string) $request->request->get('name')));
            $product->setDescription(trim((string) $request->request->get('description')));
            $product->setPrice((string) $request->request->get('price', '0'));
            $product->setWeight((string) $request->request->get('weight', '0'));
            $product->setWarehouse($em->getRepository(Warehouse::class)->find($request->request->get('warehouse')));
            // Сохраняем запись только если все ограничения выполнены.
            $errors = $validator->validate($product);

            if (count($errors) === 0) {
                $em->persist($product);
                $em->flush();

                // После сохранения возвращаемся к списку товаров.
                return $this->redirectToRoute('app_home');
            }
        }

        // Передаём форму список складов и сообщения об ошибках.
        return $this->render('product/new.html.twig', [
            'product' => $product,
            'errors' => $errors,
            'warehouses' => $em->getRepository(Warehouse::class)->findAll(),
        ]);
    }

    #[Route('/warehouses/new', name: 'app_warehouse_new', methods: ['GET', 'POST'])]
    public function newWarehouse(Request $request, EntityManagerInterface $em, ValidatorInterface $validator): Response
    {
        $warehouse = new Warehouse();
        $errors = [];

        if ($request->isMethod('POST')) {
            // Сохраняем название и адрес, введённые пользователем.
            $warehouse->setName(trim((string) $request->request->get('name')));
            $warehouse->setAddress(trim((string) $request->request->get('address')));
            $errors = $validator->validate($warehouse);

            if (count($errors) === 0) {
                $em->persist($warehouse);
                $em->flush();

                return $this->redirectToRoute('app_home');
            }
        }

        return $this->render('warehouse/new.html.twig', [
            'warehouse' => $warehouse,
            'errors' => $errors,
        ]);
    }
}
