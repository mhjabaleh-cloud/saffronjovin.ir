<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(): void
    {
        $categoryModel = new Category();
        $categories = $categoryModel->getAllSorted();
        
        // شمارش محصولات هر دسته
        foreach ($categories as &$cat) {
            $cat['product_count'] = $categoryModel->countProducts($cat['id']);
        }
        
        $this->view('admin/categories/index', [
            'categories' => $categories,
            'pageTitle' => 'مدیریت دسته‌بندی‌ها',
        ], 'admin');
    }
    
    public function create(): void
    {
        $categoryModel = new Category();
        $categories = $categoryModel->getAllSorted();
        
        $this->view('admin/categories/create', [
            'categories' => $categories,
            'pageTitle' => 'افزودن دسته‌بندی',
        ], 'admin');
    }
    
    public function store(): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/categories'));
            return;
        }
        
        $name = trim($this->input('name', ''));
        $slug = trim($this->input('slug', ''));
        $image = trim($this->input('image', ''));
        $parentId = (int) $this->input('parent_id', 0);
        $sort = (int) $this->input('sort', 0);
        
        if (empty($name) || empty($slug)) {
            flash('error', 'نام و اسلاگ الزامی است');
            $this->redirect(url('admin/categories/create'));
            return;
        }
        
        $categoryModel = new Category();
        $categoryModel->create([
            'name' => $name,
            'slug' => $slug,
            'image' => $image ?: null,
            'parent_id' => $parentId > 0 ? $parentId : null,
            'sort' => $sort,
        ]);
        
        flash('success', 'دسته‌بندی با موفقیت ایجاد شد');
        $this->redirect(url('admin/categories'));
    }
    
    public function edit(int $id): void
    {
        $categoryModel = new Category();
        $category = $categoryModel->find($id);
        
        if (!$category) {
            flash('error', 'دسته‌بندی یافت نشد');
            $this->redirect(url('admin/categories'));
            return;
        }
        
        $categories = $categoryModel->getAllSorted();
        
        $this->view('admin/categories/edit', [
            'category' => $category,
            'categories' => $categories,
            'pageTitle' => 'ویرایش: ' . $category['name'],
        ], 'admin');
    }
    
    public function update(int $id): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/categories/' . $id . '/edit'));
            return;
        }
        
        $categoryModel = new Category();
        $category = $categoryModel->find($id);
        
        if (!$category) {
            flash('error', 'دسته‌بندی یافت نشد');
            $this->redirect(url('admin/categories'));
            return;
        }
        
        $name = trim($this->input('name', ''));
        $slug = trim($this->input('slug', ''));
        $image = trim($this->input('image', ''));
        $sort = (int) $this->input('sort', 0);
        
        $categoryModel->update($id, [
            'name' => $name,
            'slug' => $slug,
            'image' => $image ?: null,
            'sort' => $sort,
        ]);
        
        flash('success', 'دسته‌بندی با موفقیت بروزرسانی شد');
        $this->redirect(url('admin/categories'));
    }
}
