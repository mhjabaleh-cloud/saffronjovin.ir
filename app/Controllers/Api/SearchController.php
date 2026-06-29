<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\Product;

class SearchController extends Controller
{
    public function query(): void
    {
        $q = trim($this->input('q', ''));
        
        if (mb_strlen($q) < 2) {
            $this->json(['success' => true, 'products' => []]);
            return;
        }
        
        $productModel = new Product();
        $products = $productModel->search($q);
        
        // افزودن تصویر و قیمت
        foreach ($products as &$product) {
            $product['image'] = $productModel->getMainImage($product['id']);
            $product['min_price'] = $productModel->getMinPrice($product['id']);
            $product['url'] = url('p/' . $product['slug']);
        }
        
        $this->json([
            'success' => true,
            'products' => $products,
        ]);
    }
}
