<?php

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

if (! function_exists('rupiah')) {
    function rupiah(int|float $angka): string
    {
        return 'Rp '.number_format($angka, 0, ',', '.');
    }
}

if (! function_exists('qr_svg')) {
    function qr_svg(string $data): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle(220),
            new SvgImageBackEnd
        );

        return (new Writer($renderer))->writeString($data);
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $status): string
    {
        return match ($status) {
            'diproses' => 'badge-kuning',
            'siap' => 'badge-biru',
            'selesai' => 'badge-hijau',
            'dibatalkan' => 'badge-merah',
        };
    }
}
