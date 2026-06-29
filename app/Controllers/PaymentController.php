<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;
use App\Services\PaymentService;

class PaymentController extends Controller
{
    public function callback(): void
    {
        $authority = $_GET['Authority'] ?? '';
        $status = $_GET['Status'] ?? '';
        $orderId = (int) ($_GET['orderId'] ?? 0);
        
        $orderModel = new Order();
        $order = $orderModel->find($orderId);
        
        if (!$order) {
            flash('error', 'سفارش یافت نشد');
            $this->redirect(url('order/failed'));
            return;
        }
        
        if ($status === 'OK') {
            $paymentService = new PaymentService();
            $refNo = $paymentService->verify($authority, $order['total']);
            
            if ($refNo) {
                $orderModel->updateStatus($orderId, 'paid', $refNo);
                $this->redirect(url('order/success?id=' . $orderId));
                return;
            }
        }
        
        $orderModel->updateStatus($orderId, 'failed');
        $this->redirect(url('order/failed?id=' . $orderId));
    }
}
