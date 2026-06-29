<?php

namespace App\Models;

use App\Core\Model;

class Faq extends Model
{
    protected string $table = 'faqs';
    
    /**
     * دریافت سوالات فعال
     */
    public function getActive(): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE active = 1 ORDER BY sort ASC";
        return $this->query($sql);
    }
}
