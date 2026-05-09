<?php
echo "<pre>";

$target = '/home/uerdzkbo/padma_app/public/images';
$link   = '/home/uerdzkbo/padmabd.org/images';

// Remove existing images folder/symlink
if (is_link($link)) {
    unlink($link);
    echo "Removed old symlink.\n";
} elseif (is_dir($link)) {
    // Rename it as backup instead of deleting
    rename($link, $link . '_backup_' . time());
    echo "Renamed existing images/ folder to backup.\n";
}

// Create symlink
if (symlink($target, $link)) {
    echo "SUCCESS: symlink created.\n";
    echo "$link -> $target\n";
} else {
    echo "FAILED to create symlink.\n";
}

echo "\nVerify:\n";
echo "is_link: " . (is_link($link) ? 'YES' : 'NO') . "\n";
echo "is_dir:  " . (is_dir($link) ? 'YES' : 'NO') . "\n";

echo "</pre>";
