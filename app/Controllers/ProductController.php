<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function show(string $slug): void
    {
        $productModel = new Product();
        
        $product = $productModel->findBySlug($slug);
        
        if (!$product) {
            throw new \Exception('محصول یافت نشد', 404);
        }
        
        // دریافت جزئیات کامل
        $product = $productModel->getWithDetails($product['id']);
        
        // بررسی نوع محصول برای نمایش scroll story
        $saffronSlugs = ['sargol', 'negin', 'pushal', 'daste', 'gift'];
        $showStory = false;
        foreach ($product['categories'] as $cat) {
            if (in_array($cat['slug'], $saffronSlugs)) {
                $showStory = true;
                break;
            }
        }
        
        $this->view('products/show', [
            'product' => $product,
            'showStory' => $showStory,
            'pageTitle' => $product['title'],
        ]);
    }
}
