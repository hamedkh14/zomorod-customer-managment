<?php
// مسیر: zomorod-crm/controllers/AuthController.php

class AuthController {
    public function login() {
        $data = ['title' => 'ورود به سیستم زمرد'];

        // لود کردن لایوت اختصاصی و خلوتِ احراز هویت
        require_once 'views/layouts/auth_header.php';
        require_once 'views/auth/login.php';
        require_once 'views/layouts/auth_footer.php';
    }
}