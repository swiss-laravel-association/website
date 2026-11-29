<?php

namespace App\Http\Controllers\Association;

use App\Http\Controllers\Controller;
use App\Models\Sponsor;
use Illuminate\Contracts\View\View;

/**
 * Local-only page that renders all sponsor logos in several styles side by side.
 */
class SponsorLogoPreviewController extends Controller
{
    /**
     * Area in px² each logo gets when sizes are normalised. A square logo ends up 60×60, a 6:1 logo 147×24.
     */
    private const int LOGO_AREA = 3600;

    private const int MAX_LOGO_WIDTH = 170;

    private const int MAX_LOGO_HEIGHT = 56;

    public function __invoke(): View
    {
        abort_unless(app()->isLocal(), 404);

        $logos = Sponsor::query()
            ->active()
            ->with('media')
            ->orderBy('type')
            ->orderBy('order')
            ->get()
            ->map(fn (Sponsor $sponsor): array => [
                'sponsor' => $sponsor,
                'url' => $sponsor->getFirstMediaUrl('logo', 'thumb'),
                'size' => $this->normalisedSize($sponsor->logoAspectRatio()),
            ]);

        return view('pages.association.sponsor-logo-preview', [
            'logos' => $logos,
        ]);
    }

    /**
     * @return array{width: int, height: int}
     */
    private function normalisedSize(?float $aspectRatio): array
    {
        $aspectRatio ??= 3.0;

        $width = sqrt(self::LOGO_AREA * $aspectRatio);
        $height = sqrt(self::LOGO_AREA / $aspectRatio);

        $scale = min(1, self::MAX_LOGO_WIDTH / $width, self::MAX_LOGO_HEIGHT / $height);

        return [
            'width' => (int) round($width * $scale),
            'height' => (int) round($height * $scale),
        ];
    }
}
