<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\ShippingMethod;
use App\Services\PaymentService;

class CheckoutController extends Controller
{
    public function index(): void
    {
        $cartModel = new Cart();
        $cart = $cartModel->getOrCreate();
        $items = $cartModel->getItems($cart['id']);
        $total = $cartModel->getTotal($cart['id']);
        
        if (empty($items)) {
            $this->redirect(url('cart'));
            return;
        }
        
        $shippingModel = new ShippingMethod();
        $shippingMethods = $shippingModel->getActive();
        
        $this->view('checkout/index', [
            'items' => $items,
            'total' => $total,
            'shippingMethods' => $shippingMethods,
            'pageTitle' => 'تکمیل خرید',
        ]);
    }
    
    public function confirm(): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('checkout'));
            return;
        }
        
        // دریافت اطلاعات فرم
        $fullName = trim($this->input('full_name', ''));
        $phone = trim($this->input('phone', ''));
        $province = trim($this->input('province', ''));
        $city = trim($this->input('city', ''));
        $addressLine = trim($this->input('address_line', ''));
        $postalCode = trim($this->input('postal_code', ''));
        $shippingMethod = $this->input('shipping_method', '');
        
        // اعتبارسنجی
        if (empty($fullName) || empty($phone) || empty($province) || empty($city) || empty($addressLine)) {
            flash('error', 'لطفاً همه فیلدها را پر کنید');
            $this->redirect(url('checkout'));
            return;
        }
        
        // دریافت سبد خرید
        $cartModel = new Cart();
        $cart = $cartModel->getOrCreate();
        $items = $cartModel->getItems($cart['id']);
        $total = $cartModel->getTotal($cart['id']);
        
        if (empty($items)) {
            flash('error', 'سبد خرید خالی است');
            $this->redirect(url('cart'));
            return;
        }
        
        // محاسبه هزینه ارسال
        $shippingModel = new ShippingMethod();
        $method = $shippingModel->findByCode($shippingMethod);
        $shippingCost = $method ? ($method['calc_json'] ? json_decode($method['calc_json'], true)['baseFee'] ?? 0 : 0) : 0;
        
        // ذخیره آدرس
        $this->db->insert('addresses', [
            'full_name' => $fullName,
            'phone' => $phone,
            'province' => $province,
            'city' => $city,
            'address_line' => $addressLine,
            'postal_code' => $postalCode,
            'type' => 'shipping',
        ]);
        
        // ایجاد سفارش
        $orderModel = new Order();
        $orderId = $orderModel->createOrder([
            'total' => $total + $shippingCost,
            'discount' => 0,
            'shipping_cost' => $shippingCost,
            'shipping_method' => $shippingMethod,
            'status' => 'pending',
            'gateway' => 'zarinpal',
        ]);
        
        // افزودن آیتم‌های سفارش
        $orderItems = [];
        foreach ($items as $item) {
            $orderItems[] = [
                'variant_id' => $item['variant_id'],
                'qty' => $item['qty'],
                'unit_price' => $item['unit_price'],
            ];
        }
        $orderModel->addItems($orderId, $orderItems);
        
        // پاکسازی سبد خرید
        $cartModel->clearCart($cart['id']);
        
        // درخواست پرداخت
        $paymentService = new PaymentService();
        $paymentUrl = $paymentService->request($orderId, $total + $shippingCost);
        
        if ($paymentUrl) {
            $this->redirect($paymentUrl);
        } else {
            // اگر درگاه پرداخت فعال نیست
            $orderModel->updateStatus($orderId, 'pending');
            $this->redirect(url('order/success?id=' . $orderId));
        }
    }
}
