<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(): void
    {
        $categoryModel = new Category();
        $productModel = new Product();
        
        $categories = $categoryModel->getAllSorted();
        $products = $productModel->getActive();
        
        // افزودن تصویر و قیمت به محصولات
        foreach ($products as &$product) {
            $product['image'] = $productModel->getMainImage($product['id']);
            $product['min_price'] = $productModel->getMinPrice($product['id']);
        }
        
        // دسته‌بندی محصولات
        $saffronSlugs = ['sargol', 'negin', 'pushal', 'daste', 'gift'];
        $saffronCatIds = array_map(function($cat) use ($saffronSlugs) {
            return in_array($cat['slug'], $saffronSlugs) ? $cat['id'] : null;
        }, $categories);
        $saffronCatIds = array_filter($saffronCatIds);
        
        $this->view('home/index', [
            'categories' => $categories,
            'products' => $products,
            'pageTitle' => 'صفحه اصلی',
        ]);
    }
}
