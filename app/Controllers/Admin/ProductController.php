<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(): void
    {
        $productModel = new Product();
        $products = $productModel->all('id DESC');
        
        foreach ($products as &$product) {
            $product['image'] = $productModel->getMainImage($product['id']);
            $product['min_price'] = $productModel->getMinPrice($product['id']);
            
            $cat = $this->db->fetchOne(
                "SELECT c.name FROM categories c 
                 JOIN product_category pc ON c.id = pc.category_id 
                 WHERE pc.product_id = :id LIMIT 1",
                ['id' => $product['id']]
            );
            $product['category'] = $cat['name'] ?? '';
            
            $varCount = $this->db->fetchOne(
                "SELECT COUNT(*) as cnt FROM variants WHERE product_id = :id",
                ['id' => $product['id']]
            );
            $product['variant_count'] = $varCount['cnt'] ?? 0;
            
            $stockSum = $this->db->fetchOne(
                "SELECT COALESCE(SUM(stock), 0) as total FROM variants WHERE product_id = :id",
                ['id' => $product['id']]
            );
            $product['total_stock'] = $stockSum['total'] ?? 0;
        }
        
        $this->view('admin/products/index', [
            'products' => $products,
            'pageTitle' => 'مدیریت محصولات',
        ], 'admin');
    }
    
    public function create(): void
    {
        $categoryModel = new Category();
        $categories = $categoryModel->getAllSorted();
        
        $this->view('admin/products/create', [
            'categories' => $categories,
            'pageTitle' => 'افزودن محصول',
        ], 'admin');
    }
    
    public function store(): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/products'));
            return;
        }
        
        $title = trim($this->input('title', ''));
        $slug = trim($this->input('slug', ''));
        $subtitle = trim($this->input('subtitle', ''));
        $description = trim($this->input('description', ''));
        $basePrice = (int) $this->input('base_price', 0);
        $categoryId = (int) $this->input('category_id', 0);
        $status = $this->input('status', 'active');
        
        if (empty($title) || empty($slug)) {
            flash('error', 'عنوان و اسلاگ الزامی است');
            $this->redirect(url('admin/products/create'));
            return;
        }
        
        // بررسی تکراری نبودن slug
        $productModel = new Product();
        $existing = $productModel->findBySlug($slug);
        if ($existing) {
            flash('error', 'این اسلاگ قبلاً استفاده شده است');
            $this->redirect(url('admin/products/create'));
            return;
        }
        
        $productId = $productModel->create([
            'title' => $title,
            'slug' => $slug,
            'subtitle' => $subtitle,
            'description' => $description,
            'base_price' => $basePrice,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        
        if ($categoryId > 0) {
            $this->db->insert('product_category', [
                'product_id' => $productId,
                'category_id' => $categoryId,
            ]);
        }
        
        flash('success', 'محصول با موفقیت ایجاد شد. حالا واریانت و تصاویر اضافه کنید.');
        $this->redirect(url('admin/products/' . $productId . '/edit'));
    }
    
    public function edit(string $id): void
    {
        $productModel = new Product();
        $product = $productModel->getWithDetails((int) $id);
        
        if (!$product) {
            flash('error', 'محصول یافت نشد');
            $this->redirect(url('admin/products'));
            return;
        }
        
        $categoryModel = new Category();
        $categories = $categoryModel->getAllSorted();
        
        // دسته فعلی محصول
        $currentCat = $this->db->fetchOne(
            "SELECT category_id FROM product_category WHERE product_id = :id LIMIT 1",
            ['id' => (int) $id]
        );
        $product['current_category_id'] = $currentCat['category_id'] ?? 0;
        
        $this->view('admin/products/edit', [
            'product' => $product,
            'categories' => $categories,
            'pageTitle' => 'ویرایش: ' . $product['title'],
        ], 'admin');
    }
    
    public function update(string $id): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/products/' . $id . '/edit'));
            return;
        }
        
        $productModel = new Product();
        $product = $productModel->find((int) $id);
        
        if (!$product) {
            flash('error', 'محصول یافت نشد');
            $this->redirect(url('admin/products'));
            return;
        }
        
        $title = trim($this->input('title', ''));
        $slug = trim($this->input('slug', ''));
        $subtitle = trim($this->input('subtitle', ''));
        $description = trim($this->input('description', ''));
        $basePrice = (int) $this->input('base_price', 0);
        $status = $this->input('status', 'active');
        $categoryId = (int) $this->input('category_id', 0);
        
        $productModel->update((int) $id, [
            'title' => $title,
            'slug' => $slug,
            'subtitle' => $subtitle,
            'description' => $description,
            'base_price' => $basePrice,
            'status' => $status,
        ]);
        
        // بروزرسانی دسته
        $this->db->delete('product_category', 'product_id = :pid', ['pid' => (int) $id]);
        if ($categoryId > 0) {
            $this->db->insert('product_category', [
                'product_id' => (int) $id,
                'category_id' => $categoryId,
            ]);
        }
        
        flash('success', 'محصول با موفقیت بروزرسانی شد');
        $this->redirect(url('admin/products/' . $id . '/edit'));
    }
    
    public function destroy(string $id): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/products'));
            return;
        }
        
        $productModel = new Product();
        $productModel->delete((int) $id);
        
        flash('success', 'محصول حذف شد');
        $this->redirect(url('admin/products'));
    }
    
    // ═══════════════════════════════════════
    //  مدیریت واریانت‌ها (قیمت / موجودی)
    // ═══════════════════════════════════════
    
    public function addVariant(string $productId): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/products/' . $productId . '/edit'));
            return;
        }
        
        $sku = trim($this->input('sku', ''));
        $price = (int) $this->input('price', 0);
        $stock = (int) $this->input('stock', 0);
        $weightGr = (int) $this->input('weight_gr', 0);
        $optWeight = trim($this->input('opt_weight', ''));
        $optPack = trim($this->input('opt_pack', ''));
        $status = $this->input('variant_status', 'active');
        
        if (empty($sku) || $price <= 0) {
            flash('error', 'SKU و قیمت الزامی است');
            $this->redirect(url('admin/products/' . $productId . '/edit'));
            return;
        }
        
        // بررسی تکراری نبودن SKU
        $existing = $this->db->fetchOne("SELECT id FROM variants WHERE sku = :sku", ['sku' => $sku]);
        if ($existing) {
            flash('error', 'این SKU قبلاً استفاده شده است');
            $this->redirect(url('admin/products/' . $productId . '/edit'));
            return;
        }
        
        $options = [];
        if (!empty($optWeight)) $options['weight'] = $optWeight;
        if (!empty($optPack))   $options['pack'] = $optPack;
        
        $this->db->insert('variants', [
            'product_id' => (int) $productId,
            'sku' => $sku,
            'options_json' => json_encode($options, JSON_UNESCAPED_UNICODE),
            'price' => $price,
            'stock' => $stock,
            'weight_gr' => $weightGr,
            'status' => $status,
        ]);
        
        flash('success', 'واریانت جدید اضافه شد');
        $this->redirect(url('admin/products/' . $productId . '/edit'));
    }
    
    public function updateVariant(string $variantId): void
    {
        if (!$this->validateCsrf()) {
            $this->json(['success' => false, 'error' => 'CSRF']);
            return;
        }
        
        $price = (int) $this->input('price', 0);
        $stock = (int) $this->input('stock', 0);
        $weightGr = (int) $this->input('weight_gr', 0);
        $optWeight = trim($this->input('opt_weight', ''));
        $optPack = trim($this->input('opt_pack', ''));
        $status = $this->input('variant_status', 'active');
        $productId = $this->input('product_id', '');
        
        $options = [];
        if (!empty($optWeight)) $options['weight'] = $optWeight;
        if (!empty($optPack))   $options['pack'] = $optPack;
        
        $this->db->update('variants', [
            'price' => $price,
            'stock' => $stock,
            'weight_gr' => $weightGr,
            'options_json' => json_encode($options, JSON_UNESCAPED_UNICODE),
            'status' => $status,
        ], 'id = :id', ['id' => (int) $variantId]);
        
        flash('success', 'واریانت بروزرسانی شد');
        $this->redirect(url('admin/products/' . $productId . '/edit'));
    }
    
    public function deleteVariant(string $variantId): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/products'));
            return;
        }
        
        $productId = $this->input('product_id', '');
        
        $this->db->delete('variants', 'id = :id', ['id' => (int) $variantId]);
        
        flash('success', 'واریانت حذف شد');
        $this->redirect(url('admin/products/' . $productId . '/edit'));
    }
    
    // ═══════════════════════════════════════
    //  مدیریت تصاویر
    // ═══════════════════════════════════════
    
    public function addImage(string $productId): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/products/' . $productId . '/edit'));
            return;
        }
        
        $imageUrl = trim($this->input('image_url', ''));
        $alt = trim($this->input('image_alt', ''));
        $sort = (int) $this->input('image_sort', 0);
        
        if (empty($imageUrl)) {
            // بررسی آپلود فایل
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
                $imageUrl = $this->handleUpload($_FILES['image_file'], (int) $productId);
                if (!$imageUrl) {
                    flash('error', 'خطا در آپلود تصویر');
                    $this->redirect(url('admin/products/' . $productId . '/edit'));
                    return;
                }
            } else {
                flash('error', 'آدرس تصویر یا فایل الزامی است');
                $this->redirect(url('admin/products/' . $productId . '/edit'));
                return;
            }
        }
        
        $this->db->insert('product_images', [
            'product_id' => (int) $productId,
            'url' => $imageUrl,
            'alt' => $alt ?: null,
            'sort' => $sort,
        ]);
        
        flash('success', 'تصویر اضافه شد');
        $this->redirect(url('admin/products/' . $productId . '/edit'));
    }
    
    public function updateImage(string $imageId): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/products'));
            return;
        }
        
        $productId = $this->input('product_id', '');
        $imageUrl = trim($this->input('image_url', ''));
        $alt = trim($this->input('image_alt', ''));
        $sort = (int) $this->input('image_sort', 0);
        
        $data = [
            'alt' => $alt ?: null,
            'sort' => $sort,
        ];
        
        if (!empty($imageUrl)) {
            $data['url'] = $imageUrl;
        }
        
        $this->db->update('product_images', $data, 'id = :id', ['id' => (int) $imageId]);
        
        flash('success', 'تصویر بروزرسانی شد');
        $this->redirect(url('admin/products/' . $productId . '/edit'));
    }
    
    public function deleteImage(string $imageId): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/products'));
            return;
        }
        
        $productId = $this->input('product_id', '');
        
        $this->db->delete('product_images', 'id = :id', ['id' => (int) $imageId]);
        
        flash('success', 'تصویر حذف شد');
        $this->redirect(url('admin/products/' . $productId . '/edit'));
    }
    
    /**
     * آپلود فایل تصویر
     */
    private function handleUpload(array $file, int $productId): ?string
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }
        
        if ($file['size'] > $maxSize) {
            return null;
        }
        
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = 'product_' . $productId . '_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
        
        $uploadDir = PUBLIC_PATH . '/uploads/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $destination = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return url('uploads/products/' . $fileName);
        }
        
        return null;
    }
}
