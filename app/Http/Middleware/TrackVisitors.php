<?php

namespace App\Http\Middleware;

use App\Support\VisitorCounter;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitors
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldCount($request)) {
            return $response;
        }

        if ($request->session()->get('visitor_counted')) {
            return $response;
        }

        VisitorCounter::hit();
        $request->session()->put('visitor_counted', true);

        return $response;
    }

    private function shouldCount(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($request->ajax() || $request->prefetch() || $request->expectsJson()) {
            return false;
        }

        // Skip admin, APIs, assets-ish paths
        if ($request->is(
            'admin',
            'admin/*',
            'livewire/*',
            'tools/*',
            'captcha/*',
            'up',
            'email-preview/*',
            'sitemap.xml',
            'robots.txt',
        )) {
            return false;
        }

        return true;
    }
}
