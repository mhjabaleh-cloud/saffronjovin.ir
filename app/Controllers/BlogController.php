<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index(): void
    {
        $blogModel = new BlogPost();
        $posts = $blogModel->getPublished();
        
        $this->view('blog/index', [
            'posts' => $posts,
            'pageTitle' => 'وبلاگ',
        ]);
    }
    
    public function show(string $slug): void
    {
        $blogModel = new BlogPost();
        $post = $blogModel->findBySlug($slug);
        
        if (!$post) {
            throw new \Exception('مقاله یافت نشد', 404);
        }
        
        $recentPosts = $blogModel->getRecent(5);
        
        $this->view('blog/show', [
            'post' => $post,
            'recentPosts' => $recentPosts,
            'pageTitle' => $post['title'],
        ]);
    }
}
