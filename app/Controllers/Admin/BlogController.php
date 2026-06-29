<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index(): void
    {
        $blogModel = new BlogPost();
        $posts = $blogModel->all('id DESC');
        
        $this->view('admin/blog/index', [
            'posts' => $posts,
            'pageTitle' => 'مدیریت وبلاگ',
        ], 'admin');
    }
    
    public function create(): void
    {
        $this->view('admin/blog/create', [
            'pageTitle' => 'افزودن مقاله',
        ], 'admin');
    }
    
    public function store(): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/blog'));
            return;
        }
        
        $title = trim($this->input('title', ''));
        $slug = trim($this->input('slug', ''));
        $body = $this->input('body', '');
        $coverImage = trim($this->input('cover_image', ''));
        $publish = $this->input('publish', '0');
        
        if (empty($title) || empty($slug)) {
            flash('error', 'عنوان و اسلاگ الزامی است');
            $this->redirect(url('admin/blog/create'));
            return;
        }
        
        $blogModel = new BlogPost();
        $blogModel->create([
            'title' => $title,
            'slug' => $slug,
            'body' => $body,
            'cover_image' => $coverImage ?: null,
            'published_at' => $publish === '1' ? date('Y-m-d H:i:s') : null,
            'author_id' => $_SESSION['user_id'] ?? null,
        ]);
        
        flash('success', 'مقاله با موفقیت ایجاد شد');
        $this->redirect(url('admin/blog'));
    }
    
    public function edit(int $id): void
    {
        $blogModel = new BlogPost();
        $post = $blogModel->find($id);
        
        if (!$post) {
            flash('error', 'مقاله یافت نشد');
            $this->redirect(url('admin/blog'));
            return;
        }
        
        $this->view('admin/blog/edit', [
            'post' => $post,
            'pageTitle' => 'ویرایش: ' . $post['title'],
        ], 'admin');
    }
    
    public function update(int $id): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('admin/blog/' . $id . '/edit'));
            return;
        }
        
        $blogModel = new BlogPost();
        $post = $blogModel->find($id);
        
        if (!$post) {
            flash('error', 'مقاله یافت نشد');
            $this->redirect(url('admin/blog'));
            return;
        }
        
        $title = trim($this->input('title', ''));
        $slug = trim($this->input('slug', ''));
        $body = $this->input('body', '');
        $coverImage = trim($this->input('cover_image', ''));
        $publish = $this->input('publish', '0');
        
        $data = [
            'title' => $title,
            'slug' => $slug,
            'body' => $body,
            'cover_image' => $coverImage ?: null,
        ];
        
        // اگر منتشر نشده و الان می‌خواد منتشر بشه
        if ($publish === '1' && empty($post['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        
        $blogModel->update($id, $data);
        
        flash('success', 'مقاله با موفقیت بروزرسانی شد');
        $this->redirect(url('admin/blog'));
    }
}
