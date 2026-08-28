<?php

namespace App\Http\Controllers;

use App\Models\Advantage;
use App\Models\Certification;
use App\Models\CompanyValue;
use App\Models\Partner;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()->ordered()->get();
        $portfolios = Portfolio::active()->ordered()->get();
        $team = TeamMember::active()->ordered()->get();
        $partners = Partner::active()->ordered()->get();
        $certifications = Certification::active()->ordered()->get();
        $companyValues = CompanyValue::active()->ordered()->get();
        $advantages = Advantage::active()->ordered()->get();
        $settings = SiteSetting::allSettings();

        return view('home', compact(
            'services', 'portfolios', 'team', 'partners', 'certifications',
            'companyValues', 'advantages', 'settings'
        ));
    }
}
