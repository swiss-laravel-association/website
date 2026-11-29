<?php

namespace App\Helpers;

/**
 * Reads width / height of a raster image or an SVG file.
 */
class ImageAspectRatio
{
    public static function forFile(string $path): ?float
    {
        if (! is_file($path)) {
            return null;
        }

        if (str_ends_with(strtolower($path), '.svg')) {
            return self::forSvg((string) file_get_contents($path));
        }

        $size = @getimagesize($path);

        if ($size === false || $size[1] === 0) {
            return null;
        }

        return $size[0] / $size[1];
    }

    public static function forSvg(string $svg): ?float
    {
        if (preg_match('/<svg\b[^>]*>/i', $svg, $tag) !== 1) {
            return null;
        }

        if (preg_match('/viewBox=["\']\s*[-\d.]+[\s,]+[-\d.]+[\s,]+([\d.]+)[\s,]+([\d.]+)\s*["\']/i', $tag[0], $viewBox) === 1 && (float) $viewBox[2] > 0) {
            return (float) $viewBox[1] / (float) $viewBox[2];
        }

        if (preg_match('/\bwidth=["\']([\d.]+)/i', $tag[0], $width) === 1
            && preg_match('/\bheight=["\']([\d.]+)/i', $tag[0], $height) === 1
            && (float) $height[1] > 0) {
            return (float) $width[1] / (float) $height[1];
        }

        return null;
    }
}
