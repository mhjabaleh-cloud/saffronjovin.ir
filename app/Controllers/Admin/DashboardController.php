<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index(): void
    {
        $productModel = new Product();
        $categoryModel = new Category();
        $orderModel = new Order();
        
        $stats = [
            'products' => $productModel->count(),
            'categories' => $categoryModel->count(),
            'orders' => $orderModel->count(),
            'pendingOrders' => $orderModel->count("status = 'pending'"),
        ];
        
        $recentOrders = $orderModel->getRecent(10);
        
        $this->view('admin/dashboard', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'pageTitle' => 'داشبورد',
        ], 'admin');
    }
}
