<?php
// Bypass Laravel to test GD directly
header('Content-Type: application/json');

$result = [
    'gd_loaded' => extension_loaded('gd'),
    'imagick_loaded' => extension_loaded('imagick'),
    'gd_info' => function_exists('gd_info') ? gd_info() : null,
    'php_version' => PHP_VERSION,
    'php_ini' => php_ini_loaded_file(),
];

// Try to load Intervention Image
try {
    require __DIR__ . '/../vendor/autoload.php';
    $result['autoload'] = 'success';
    
    $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
    $result['image_manager'] = 'initialized successfully';
} catch (\Exception $e) {
    $result['image_manager_error'] = $e->getMessage();
    $result['trace'] = $e->getTraceAsString();
}

echo json_encode($result, JSON_PRETTY_PRINT);
