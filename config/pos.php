<?php

return [
    'default_tax_rate' => env('POS_DEFAULT_TAX_RATE', 0.08),

    'thermal_printer' => [
        'enabled' => env('POS_THERMAL_PRINTER_ENABLED', false),
        'connector' => env('POS_THERMAL_PRINTER_CONNECTOR', 'file'),
        'path' => env('POS_THERMAL_PRINTER_PATH', 'php://stdout'),
        'host' => env('POS_THERMAL_PRINTER_HOST'),
        'port' => (int) env('POS_THERMAL_PRINTER_PORT', 9100),
        'device_name' => env('POS_THERMAL_PRINTER_DEVICE_NAME', 'Boutique POS'),
    ],
];
