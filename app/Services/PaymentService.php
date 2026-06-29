<?php

namespace App\Services;

use App\Models\Order;

/**
 * سرویس پرداخت زرین‌پال
 */
class PaymentService
{
    private string $merchantId;
    private bool $sandbox;
    private string $callbackUrl;
    
    public function __construct()
    {
        $config = config('zarinpal');
        $this->merchantId = $config['merchant_id'] ?? '';
        $this->sandbox = $config['sandbox'] ?? true;
        $this->callbackUrl = config('url') . '/payment/callback';
    }
    
    /**
     * درخواست پرداخت
     */
    public function request(int $orderId, int $amount): ?string
    {
        if (empty($this->merchantId)) {
            // اگر merchant_id تنظیم نشده، null برگردان
            return null;
        }
        
        $url = $this->sandbox 
            ? 'https://sandbox.zarinpal.com/pg/v4/payment/request.json'
            : 'https://api.zarinpal.com/pg/v4/payment/request.json';
        
        $data = [
            'merchant_id' => $this->merchantId,
            'amount' => $amount * 10, // تبدیل به ریال
            'callback_url' => $this->callbackUrl . '?orderId=' . $orderId,
            'description' => "سفارش شماره {$orderId} - زعفران جوین",
        ];
        
        $response = $this->sendRequest($url, $data);
        
        if ($response && isset($response['data']['authority'])) {
            $authority = $response['data']['authority'];
            
            // ذخیره authority در سفارش
            $orderModel = new Order();
            $orderModel->update($orderId, ['ref_no' => $authority]);
            
            $payUrl = $this->sandbox
                ? "https://sandbox.zarinpal.com/pg/StartPay/{$authority}"
                : "https://www.zarinpal.com/pg/StartPay/{$authority}";
            
            return $payUrl;
        }
        
        return null;
    }
    
    /**
     * تأیید پرداخت
     */
    public function verify(string $authority, int $amount): ?string
    {
        if (empty($this->merchantId)) {
            return null;
        }
        
        $url = $this->sandbox
            ? 'https://sandbox.zarinpal.com/pg/v4/payment/verify.json'
            : 'https://api.zarinpal.com/pg/v4/payment/verify.json';
        
        $data = [
            'merchant_id' => $this->merchantId,
            'authority' => $authority,
            'amount' => $amount * 10,
        ];
        
        $response = $this->sendRequest($url, $data);
        
        if ($response && isset($response['data']['code'])) {
            $code = $response['data']['code'];
            
            if ($code == 100 || $code == 101) {
                return $response['data']['ref_id'] ?? $authority;
            }
        }
        
        return null;
    }
    
    /**
     * ارسال درخواست HTTP
     */
    private function sendRequest(string $url, array $data): ?array
    {
        $ch = curl_init();
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json',
            ],
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            error_log("ZarinPal Error: {$error}");
            return null;
        }
        
        return json_decode($response, true);
    }
}
