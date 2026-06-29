<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function success(): void
    {
        $orderId = (int) ($_GET['id'] ?? 0);
        
        $this->view('orders/success', [
            'orderId' => $orderId,
            'pageTitle' => 'سفارش موفق',
        ]);
    }
    
    public function failed(): void
    {
        $orderId = (int) ($_GET['id'] ?? 0);
        
        $this->view('orders/failed', [
            'orderId' => $orderId,
            'pageTitle' => 'خطا در پرداخت',
        ]);
    }
}
