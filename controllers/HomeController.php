<?php
// مسیر: zomorod-crm/controllers/HomeController.php

class HomeController extends Controller {
    
    public $securityRules = [
        'index' => ['auth' => true],
    ];

    public function index() {
        // ارسال یک دیتای ساده به فرانت‌اَند
        $this->view('home', ['title' => 'داشبورد مدیریت زمرد']);
    }
}