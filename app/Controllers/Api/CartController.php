<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\Cart;
use App\Models\Variant;

class CartController extends Controller
{
    public function add(): void
    {
        $variantId = (int) $this->input('variant_id');
        $qty = (int) $this->input('qty', 1);
        
        if ($variantId <= 0 || $qty <= 0) {
            $this->json(['success' => false, 'error' => 'ورودی نامعتبر'], 400);
            return;
        }
        
        $variantModel = new Variant();
        $variant = $variantModel->find($variantId);
        
        if (!$variant) {
            $this->json(['success' => false, 'error' => 'واریانت یافت نشد'], 404);
            return;
        }
        
        if (!$variantModel->hasStock($variantId, $qty)) {
            $this->json(['success' => false, 'error' => 'موجودی کافی نیست'], 400);
            return;
        }
        
        $cartModel = new Cart();
        $cart = $cartModel->getOrCreate();
        $cartModel->addItem($cart['id'], $variantId, $qty, $variant['price']);
        
        $this->json([
            'success' => true,
            'message' => 'به سبد خرید اضافه شد',
            'cartCount' => $cartModel->countItems($cart['id']),
        ]);
    }
    
    public function get(): void
    {
        $cartModel = new Cart();
        $cart = $cartModel->getOrCreate();
        $items = $cartModel->getItems($cart['id']);
        $total = $cartModel->getTotal($cart['id']);
        
        $this->json([
            'success' => true,
            'items' => $items,
            'total' => $total,
            'count' => $cartModel->countItems($cart['id']),
        ]);
    }
}
