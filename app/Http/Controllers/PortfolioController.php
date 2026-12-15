<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Data\PortfolioData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    /**
     * Render the Home editorial landing page with unfolding paper hero.
     */
    public function home(): View
    {
        return view('pages.home', [
            'profile' => PortfolioData::profile(),
            'capabilities' => PortfolioData::capabilities(),
            'approachStrip' => PortfolioData::approachStrip(),
            'works' => PortfolioData::works(),
            'activeRoute' => 'home',
        ]);
    }

    /**
     * Render the Profile / CV & Project Inquiry page.
     */
    public function profile(): View
    {
        return view('pages.profile', [
            'profile' => PortfolioData::profile(),
            'activeRoute' => 'profile',
        ]);
    }

    /**
     * Render the Works index grid with optional discipline filter.
     */
    public function works(Request $request): View
    {
        $selectedCategory = (string) $request->query('category', 'all');
        $allWorks = PortfolioData::works();

        $filteredWorks = $selectedCategory === 'all'
            ? $allWorks
            : array_values(array_filter(
                $allWorks,
                static fn (array $work): bool => $work['category'] === $selectedCategory
            ));

        if ($filteredWorks === []) {
            $selectedCategory = 'all';
            $filteredWorks = $allWorks;
        }

        return view('pages.works', [
            'profile' => PortfolioData::profile(),
            'works' => $filteredWorks,
            'selectedCategory' => $selectedCategory,
            'activeRoute' => 'works',
        ]);
    }

    /**
     * Render an individual sticky editorial Project Detail page.
     */
    public function showWork(string $slug): View
    {
        $resolved = PortfolioData::findWorkWithNeighbors($slug);
        abort_if($resolved === null, 404);

        return view('pages.work-detail', [
            'profile' => PortfolioData::profile(),
            'work' => $resolved['work'],
            'prevWork' => $resolved['prev'],
            'nextWork' => $resolved['next'],
            'activeRoute' => 'works',
        ]);
    }

    /**
     * Validate and confirm a Project Inquiry submission without requiring DB writes.
     */
    public function submitInquiry(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'project_type' => ['required', 'string', 'max:1000'],
        ]);

        $profile = PortfolioData::profile();
        $subject = rawurlencode('Portfolio Inquiry from ' . $validated['first_name'] . ' ' . $validated['last_name']);
        $body = rawurlencode(
            "Nama: {$validated['first_name']} {$validated['last_name']}\n" .
            "Email: {$validated['email']}\n" .
            'Telepon: ' . ($validated['phone'] ?: '-') . "\n\n" .
            "Detail Proyek:\n{$validated['project_type']}"
        );

        return redirect()
            ->route('profile')
            ->withFragment('inquiry')
            ->with('inquiry_success', [
                'sender' => $validated['first_name'] . ' ' . $validated['last_name'],
                'mailto_url' => "mailto:{$profile['email']}?subject={$subject}&body={$body}",
            ]);
    }
}
