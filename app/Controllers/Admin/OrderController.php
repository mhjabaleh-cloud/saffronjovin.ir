<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(): void
    {
        $orderModel = new Order();
        $orders = $orderModel->all('created_at DESC');
        
        $this->view('admin/orders/index', [
            'orders' => $orders,
            'pageTitle' => 'مدیریت سفارشات',
        ], 'admin');
    }
    
    public function show(int $id): void
    {
        $orderModel = new Order();
        $order = $orderModel->find($id);
        
        if (!$order) {
            flash('error', 'سفارش یافت نشد');
            $this->redirect(url('admin/orders'));
            return;
        }
        
        $items = $orderModel->getItems($id);
        
        // دریافت آدرس
        $address = $this->db->fetchOne(
            "SELECT * FROM addresses ORDER BY id DESC LIMIT 1"
        );
        
        $this->view('admin/orders/show', [
            'order' => $order,
            'items' => $items,
            'address' => $address,
            'pageTitle' => 'سفارش #' . $id,
        ], 'admin');
    }
    
    public function updateStatus(int $id): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/orders/' . $id));
            return;
        }
        
        $status = $this->input('status', 'pending');
        
        $orderModel = new Order();
        $orderModel->updateStatus($id, $status);
        
        flash('success', 'وضعیت سفارش بروزرسانی شد');
        $this->redirect(url('admin/orders/' . $id));
    }
}
