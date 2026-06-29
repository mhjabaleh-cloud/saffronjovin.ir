<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function show(string $slug): void
    {
        $categoryModel = new Category();
        $productModel = new Product();
        
        $category = $categoryModel->findBySlug($slug);
        
        if (!$category) {
            throw new \Exception('دسته‌بندی یافت نشد', 404);
        }
        
        $categories = $categoryModel->getAllSorted();
        $products = $productModel->getByCategory($category['id']);
        
        // افزودن تصویر و قیمت به محصولات
        foreach ($products as &$product) {
            $product['image'] = $productModel->getMainImage($product['id']);
            $product['min_price'] = $productModel->getMinPrice($product['id']);
        }
        
        $this->view('categories/show', [
            'category' => $category,
            'categories' => $categories,
            'products' => $products,
            'pageTitle' => $category['name'],
        ]);
    }
}
