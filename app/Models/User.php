<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';
    
    /**
     * ایجاد کاربر جدید
     */
    public function createUser(string $name, string $email, string $password, string $role = 'customer'): int
    {
        return $this->create([
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'role' => $role,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
    
    /**
     * یافتن با ایمیل
     */
    public function findByEmail(string $email): ?array
    {
        return $this->findBy('email', $email);
    }
}
