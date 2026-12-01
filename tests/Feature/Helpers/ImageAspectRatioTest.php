<?php

declare(strict_types=1);

use App\Helpers\ImageAspectRatio;

it('reads the aspect ratio from an svg viewBox', function (): void {
    expect(ImageAspectRatio::forSvg('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 100"></svg>'))->toBe(3.0);
});

it('falls back to svg width and height attributes', function (): void {
    expect(ImageAspectRatio::forSvg('<svg width="150" height="50px"></svg>'))->toBe(3.0);
});

it('returns null for an svg without size information', function (): void {
    expect(ImageAspectRatio::forSvg('<svg></svg>'))->toBeNull()
        ->and(ImageAspectRatio::forSvg('not an svg'))->toBeNull();
});

it('reads the aspect ratio of a raster image', function (): void {
    $path = tempnam(sys_get_temp_dir(), 'logo').'.png';
    imagepng(imagecreatetruecolor(400, 100), $path);

    expect(ImageAspectRatio::forFile($path))->toBe(4.0);

    unlink($path);
});

it('returns null for a missing file', function (): void {
    expect(ImageAspectRatio::forFile('/does/not/exist.png'))->toBeNull();
});
