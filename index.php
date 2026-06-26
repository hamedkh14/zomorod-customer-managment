<?php

require_once 'core/ErrorHandler.php';
ErrorHandler::register();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🌟 تزریق لایه محافظتی تشخیص ورود خودکار و پایداری توکن
require_once 'core/AuthMiddleware.php';
AuthMiddleware::handleRememberMe();

// 🔥 اضافه کردن و بارگذاری موتور چندزبانه
require_once 'core/Language.php';
Language::load();

require_once 'config/database.php';
require_once 'core/Database.php';
require_once 'core/Controller.php';
require_once 'core/App.php';

$app = new App();