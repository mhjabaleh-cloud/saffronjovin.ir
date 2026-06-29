<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Faq;

class FaqController extends Controller
{
    public function index(): void
    {
        $faqModel = new Faq();
        $faqs = $faqModel->getActive();
        
        $this->view('faq/index', [
            'faqs' => $faqs,
            'pageTitle' => 'سوالات متداول',
        ]);
    }
}
