<?php

use App\Support\ContentImage;

if (! function_exists('content_image_url')) {
    /**
     * URL publik gambar konten portal sesuai disk upload aktif.
     */
    function content_image_url(?string $path): string
    {
        return ContentImage::url($path);
    }
}
