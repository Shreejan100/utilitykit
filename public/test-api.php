<?php
// Quick API test
header('Content-Type: application/json');

echo json_encode([
    'gd_loaded' => extension_loaded('gd'),
    'gd_info' => function_exists('gd_info') ? gd_info() : 'gd_info not available',
    'intervention_image' => class_exists('Intervention\Image\ImageManager'),
    'php_version' => PHP_VERSION,
]);
