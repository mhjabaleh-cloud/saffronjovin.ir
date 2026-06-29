<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Cart;
use App\Models\Variant;

class CartController extends Controller
{
    public function index(): void
    {
        $cartModel = new Cart();
        $cart = $cartModel->getOrCreate();
        $items = $cartModel->getItems($cart['id']);
        $total = $cartModel->getTotal($cart['id']);
        
        $this->view('cart/index', [
            'items' => $items,
            'total' => $total,
            'pageTitle' => 'سبد خرید',
        ]);
    }
    
    public function add(): void
    {
        if (!$this->validateCsrf()) {
            $this->json(['success' => false, 'error' => 'Invalid CSRF token'], 403);
            return;
        }
        
        $variantId = (int) $this->input('variant_id');
        $qty = (int) $this->input('qty', 1);
        
        if ($variantId <= 0 || $qty <= 0) {
            $this->json(['success' => false, 'error' => 'ورودی نامعتبر']);
            return;
        }
        
        $variantModel = new Variant();
        $variant = $variantModel->find($variantId);
        
        if (!$variant) {
            $this->json(['success' => false, 'error' => 'واریانت یافت نشد']);
            return;
        }
        
        if (!$variantModel->hasStock($variantId, $qty)) {
            $this->json(['success' => false, 'error' => 'موجودی کافی نیست']);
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
    
    public function update(): void
    {
        if (!$this->validateCsrf()) {
            $this->redirect(url('cart'));
            return;
        }
        
        $itemId = (int) $this->input('item_id');
        $qty = (int) $this->input('qty');
        
        $cartModel = new Cart();
        
        if ($qty <= 0) {
            $cartModel->removeItem($itemId);
        } else {
            $cartModel->updateItemQty($itemId, $qty);
        }
        
        flash('success', 'سبد خرید بروزرسانی شد');
        $this->redirect(url('cart'));
    }
    
    public function remove(): void
    {
        if (!$this->validateCsrf()) {
            $this->redirect(url('cart'));
            return;
        }
        
        $itemId = (int) $this->input('item_id');
        
        $cartModel = new Cart();
        $cartModel->removeItem($itemId);
        
        flash('success', 'محصول از سبد حذف شد');
        $this->redirect(url('cart'));
    }
}
