<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirect(url());
            return;
        }
        
        $this->view('auth/login', [
            'pageTitle' => 'ورود',
        ]);
    }
    
    public function login(): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('login'));
            return;
        }
        
        $email = trim($this->input('email', ''));
        $password = $this->input('password', '');
        
        if (empty($email) || empty($password)) {
            flash('error', 'لطفاً ایمیل و رمز عبور را وارد کنید');
            $this->redirect(url('login'));
            return;
        }
        
        if (Auth::attempt($email, $password)) {
            flash('success', 'با موفقیت وارد شدید');
            
            // اگر ادمین است به پنل برود
            if (Auth::isAdmin()) {
                $this->redirect(url('admin'));
            } else {
                $this->redirect(url());
            }
        } else {
            flash('error', 'ایمیل یا رمز عبور اشتباه است');
            $this->redirect(url('login'));
        }
    }
    
    public function registerForm(): void
    {
        if (Auth::check()) {
            $this->redirect(url());
            return;
        }
        
        $this->view('auth/register', [
            'pageTitle' => 'ثبت‌نام',
        ]);
    }
    
    public function register(): void
    {
        if (!$this->validateCsrf()) {
            flash('error', 'خطای امنیتی');
            $this->redirect(url('register'));
            return;
        }
        
        $name = trim($this->input('name', ''));
        $email = trim($this->input('email', ''));
        $password = $this->input('password', '');
        $passwordConfirm = $this->input('password_confirm', '');
        
        // اعتبارسنجی
        if (empty($name) || empty($email) || empty($password)) {
            flash('error', 'لطفاً همه فیلدها را پر کنید');
            $this->redirect(url('register'));
            return;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'ایمیل معتبر نیست');
            $this->redirect(url('register'));
            return;
        }
        
        if (strlen($password) < 6) {
            flash('error', 'رمز عبور باید حداقل ۶ کاراکتر باشد');
            $this->redirect(url('register'));
            return;
        }
        
        if ($password !== $passwordConfirm) {
            flash('error', 'رمز عبور و تکرار آن مطابقت ندارند');
            $this->redirect(url('register'));
            return;
        }
        
        $userModel = new User();
        
        // بررسی تکراری نبودن ایمیل
        if ($userModel->findByEmail($email)) {
            flash('error', 'این ایمیل قبلاً ثبت شده است');
            $this->redirect(url('register'));
            return;
        }
        
        // ایجاد کاربر
        $userId = $userModel->createUser($name, $email, $password);
        
        // لاگین خودکار
        $user = $userModel->find($userId);
        Auth::login($user);
        
        flash('success', 'ثبت‌نام با موفقیت انجام شد');
        $this->redirect(url());
    }
    
    public function logout(): void
    {
        Auth::logout();
        flash('success', 'با موفقیت خارج شدید');
        $this->redirect(url());
    }
}
