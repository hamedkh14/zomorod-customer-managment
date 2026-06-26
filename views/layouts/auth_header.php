<?php // مسیر: zomorod-crm/views/layouts/auth_header.php ?>
<!DOCTYPE html>
<html lang="fa" dir="<?php echo Language::getDirection(); ?>" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title'] ?? 'ورود به سیستم'; ?></title>
    
    <link rel="stylesheet" href="/public/assets/css/style.css">
    <script src="/public/assets/js/tailwindcss.js"></script>
    <script>
      tailwind.config = {
          theme: {
              extend: {
                  colors: {
                      zyellow: {
                          DEFAULT: '#FFD31A',
                          dark: '#e6bd17'
                      },
                      zgold: {
                          bg: '#F4EFE6', // پس‌زمینه کرم-طلایی ملایم الگو
                          card: '#FFFFFF'
                      }
                  },
                  borderRadius: {
                      '3xl': '24px'
                  }
              }
          }
      }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;700&display=swap');
        body { font-family: 'Vazirmatn', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-zgold-bg flex items-center justify-center p-4 antialiased">