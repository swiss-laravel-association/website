<?php

namespace App\Http\Controllers\Association;

use App\Helpers\Breadcrumbs;
use App\Http\Controllers\Controller;
use App\Models\Sponsor;
use Illuminate\Contracts\View\View;
use Laravel\Head\Facades\Head;

class SponsorsController extends Controller
{
    public function __invoke(): View
    {
        Head::title('Sponsors')
            ->description('The companies and individuals supporting the Swiss Laravel Association — founding sponsors, supporters, event hosts and technology partners.');

        return view('pages.association.sponsors', [
            'foundingSponsors' => Sponsor::founding()->active()->with('media')->orderBy('order')->get(),
            'supporters' => Sponsor::supporter()->active()->with('media')->orderBy('order')->get(),
            'locationSponsors' => Sponsor::location()->active()->with('media')->orderBy('order')->get(),
            'technologyPartners' => Sponsor::technology()->active()->with('media')->orderBy('order')->get(),
            'breadcrumbs' => Breadcrumbs::make()
                ->add('Association')
                ->add('Sponsors'),
        ]);
    }
}
