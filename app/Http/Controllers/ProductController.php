<?php

namespace App\Http\Controllers;
use App\Services\ProductService;
use App\Services\TaskService;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(ProductService $productService, TaskService $taskService)
    {
        $newProduct = [
            'id' => 4,
            'name' => 'Notebook',
            'category' => 'School Supplies'
        ];

        $productService->insert($newProduct);

        $taskService->add('Add to cart');
        $taskService->add('Checkout');

        $data = [
            'products' => $productService->listProducts(),
            'tasks' => $taskService->getAllTasks(),
            'shareVariable' => 'This is my shared variable',
            'productKey' => 'ABC123'
        ];

        return view('products.index', $data);
    }

    public function show(ProductService $productService, $id)
    {
        $product = collect($productService->listProducts())
            ->firstWhere('id', $id);

        return $product;
    }
}