<?php
// مسیر: zomorod-crm/views/components/input.php
$mode        = $props['mode'] ?? 'text'; // text, phone, textarea, toggle
$label       = $props['label'] ?? null;
$name        = $props['name'] ?? '';
$placeholder = $props['placeholder'] ?? '';
$value       = $props['value'] ?? '';
$error       = $props['error'] ?? null;

$borderClass = $error ? "border-red-500 focus:ring-red-200" : "border-gray-200 focus:border-zyellow focus:ring-zyellow-light/30";
?>

<div class="w-full">
    <?php if ($label && $mode !== 'toggle'): ?>
        <label class="block text-xs font-semibold mb-2 <?php echo $error ? 'text-red-500' : 'text-gray-600'; ?>">
            <?php echo $label; ?>
        </label>
    <?php endif; ?>

    <?php if ($mode === 'text'): ?>
        <input type="text" name="<?php echo $name; ?>" placeholder="<?php echo $placeholder; ?>" value="<?php echo $value; ?>" class="w-full px-4 py-2.5 text-sm bg-white border rounded-xl outline-none focus:ring-2 transition-all <?php echo $borderClass; ?>">
    
    <?php elseif ($mode === 'phone'): ?>
        <input type="text" inputmode="numeric" dir="ltr" name="<?php echo $name; ?>" placeholder="<?php echo $placeholder; ?>" value="<?php echo $value; ?>" class="w-full px-4 py-2.5 text-sm bg-white border rounded-xl outline-none focus:ring-2 transition-all en-text text-left <?php echo $borderClass; ?>">
    
    <?php elseif ($mode === 'textarea'): ?>
        <textarea name="<?php echo $name; ?>" placeholder="<?php echo $placeholder; ?>" rows="4" class="w-full px-4 py-2.5 text-sm bg-white border rounded-xl outline-none focus:ring-2 transition-all <?php echo $borderClass; ?>"><?php echo $value; ?></textarea>
    
    <?php elseif ($mode === 'toggle'): ?>
        <label class="flex items-center justify-between cursor-pointer select-none bg-gray-50 p-3 rounded-xl border border-gray-100">
            <span class="text-xs font-semibold text-gray-600"><?php echo $label; ?></span>
            <div class="relative">
                <input type="checkbox" name="<?php echo $name; ?>" <?php echo $value ? 'checked' : ''; ?> class="sr-only z-toggle-input">
                <div class="w-11 h-6 bg-gray-200 rounded-full transition-colors z-toggle-bg"></div>
                <div class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform transform z-toggle-dot"></div>
            </div>
        </label>
        <style>
            .z-toggle-input:checked ~ .z-toggle-bg { background-color: #FFD31A; }
            .z-toggle-input:checked ~ .z-toggle-dot { transform: translateX(20px); background-color: #111827; }
        </style>
    <?php endif; ?>
</div>