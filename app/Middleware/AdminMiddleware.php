<?php

namespace App\Middleware;

use App\Core\Auth;

class AdminMiddleware
{
    public function handle(): bool
    {
        if (!Auth::check()) {
            flash('error', 'برای دسترسی به این بخش باید وارد شوید');
            redirect(url('login'));
            return false;
        }
        
        if (!Auth::isAdmin()) {
            flash('error', 'شما دسترسی به این بخش ندارید');
            redirect(url());
            return false;
        }
        
        return true;
    }
}
