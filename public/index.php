<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode([
    'app' => 'agri-crop-analytics-blade-laravel-v2026-107',
    'category' => 'AgriTech Crop Analytics & Sensor Suite',
    'tech' => 'PHP / Laravel & Blade',
    'status' => 'operational'
]);
