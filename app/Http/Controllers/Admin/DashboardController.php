<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientLogo;
use App\Models\FleetApplication;
use App\Models\FranchiseApplication;
use App\Models\Hub;
use App\Models\Inquiry;
use App\Models\JobApplication;
use App\Models\NewsPost;
use App\Models\PickupRequest;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'services' => Service::query()->count(),
                'posts' => NewsPost::query()->count(),
                'clients' => ClientLogo::query()->count(),
                'locations' => Hub::query()->count(),
                'contact_leads' => Inquiry::query()->where('type', '!=', 'quote')->where('status', 'new')->count(),
                'quote_leads' => Inquiry::query()->where('type', 'quote')->where('status', 'new')->count(),
                'pickup_leads' => PickupRequest::query()->where('status', 'new')->count(),
                'job_leads' => JobApplication::query()->where('status', 'new')->count(),
                'franchise_leads' => FranchiseApplication::query()->where('status', 'new')->count(),
                'fleet_leads' => FleetApplication::query()->where('status', 'new')->count(),
            ],
        ]);
    }
}
