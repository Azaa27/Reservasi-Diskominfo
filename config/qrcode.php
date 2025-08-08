<?php

return [
    /*
    |--------------------------------------------------------------------------
    | QR Code Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for QR Code generation using simple-qrcode package
    |
    */

    'default' => env('QRCODE_DRIVER', 'gd'),
    
    'gd' => [
        'writer' => \BaconQrCode\Writer::class,
        'renderer' => \BaconQrCode\Renderer\ImageRenderer::class,
        'rendererStyle' => \BaconQrCode\Renderer\RendererStyle\RendererStyle::class,
        'imageBackEnd' => \BaconQrCode\Renderer\Image\GdImageBackEnd::class,
    ],
    
    'svg' => [
        'writer' => \BaconQrCode\Writer::class,
        'renderer' => \BaconQrCode\Renderer\PlainTextRenderer::class,
    ],
];
