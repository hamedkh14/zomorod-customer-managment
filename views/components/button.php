<?php
// مسیر: zomorod-crm/views/components/button.php

$type    = $props['type'] ?? 'button'; // submit, button
$href    = $props['href'] ?? null;     // اگر لینک باشد
$text    = $props['text'] ?? 'دکمه';
$variant = $props['variant'] ?? 'primary'; // primary, secondary, danger
$attr    = $props['attr'] ?? '';       // ویژگی‌های دلخواه مثل onclick یا id

$baseClass = "inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium rounded-xl shadow-sm focus:ring-4 transition-all duration-200 outline-none select-none active:scale-[0.98]";

if ($variant === 'primary') {
    $classes = "{$baseClass} bg-zyellow hover:bg-zyellow-dark text-gray-900 focus:ring-zyellow-light/50";
} elseif ($variant === 'secondary') {
    $classes = "{$baseClass} bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 focus:ring-gray-100";
} elseif ($variant === 'danger') {
    $classes = "{$baseClass} bg-red-500 hover:bg-red-600 text-white focus:ring-red-200";
}
?>

<?php if ($href): ?>
    <a href="<?php echo $href; ?>" class="<?php echo $classes; ?>" <?php echo $attr; ?>>
        <?php echo $text; ?>
    </a>
<?php else: ?>
    <button type="<?php echo $type; ?>" class="<?php echo $classes; ?>" <?php echo $attr; ?>>
        <?php echo $text; ?>
    </button>
<?php endif; ?>