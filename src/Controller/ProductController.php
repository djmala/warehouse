<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Repository\WarehouseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/products', name: 'product_index', methods: ['GET'])]
    public function index(ProductRepository $repository): Response
    {
        return $this->render('product/index.html.twig', [
            'products' => $repository->findAllWithWarehouses()
        ]);
    }

    #[Route('/products/new', name: 'product_new', methods: ['GET', 'POST'])]
    public function create(
        Request $request,
        WarehouseRepository $warehouseRepository,
        EntityManagerInterface $manager
    ): Response {
        $data = ['name' => '', 'description' => '', 'price' => '', 'weight' => '', 'warehouse' => ''];
        $error = null;

        if ($request->isMethod('POST')) {
            foreach ($data as $field => $value) {
                $data[$field] = $request->request->getString($field);
            }

            try {
                if (!$this->isCsrfTokenValid('product_new', $request->request->getString('_token'))) {
                    throw new Exception('Обновите страницу и отправьте форму ещё раз');
                }

                if (!is_numeric($data['price']) || !is_numeric($data['weight'])) {
                    throw new Exception('Цена и вес должны быть числами');
                }

                if (!ctype_digit($data['warehouse'])) {
                    throw new Exception('Выберите склад');
                }

                $warehouse = $warehouseRepository->find((int) $data['warehouse']);
                if ($warehouse === null) {
                    throw new Exception('Склад не найден');
                }

                $product = new Product(
                    $data['name'],
                    $data['description'],
                    (float) $data['price'],
                    (float) $data['weight'],
                    $warehouse
                );
                $manager->persist($product);
                $manager->flush();

                return $this->redirectToRoute('product_index');
            } catch (Exception $exception) {
                $error = $exception->getMessage();
            }
        }

        return $this->render('product/new.html.twig', [
            'warehouses' => $warehouseRepository->findBy([], ['id' => 'ASC']),
            'data' => $data,
            'error' => $error
        ]);
    }
}
