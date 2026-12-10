<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\WarehouseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class WarehouseController extends AbstractController
{
    #[Route('/warehouses', name: 'warehouse_index', methods: ['GET'])]
    public function index(WarehouseRepository $repository): Response
    {
        return $this->render('warehouse/index.html.twig', [
            'warehouses' => $repository->findAllWithProductCount()
        ]);
    }
}
