<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Inquiry;
use App\Services\CompanyScoringService;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    public function __construct(private CompanyScoringService $scoring)
    {
    }

    public function index(Request $request)
    {
        $companies = Company::query()
            ->with('category')
            ->withCount([
                'approvedListings as approved_listings',
                'projects as projects_count',
                'inquiries as inquiries',
                'inquiries as handled' => function ($q) {
                    $q->whereIn('status', Inquiry::HANDLED_STATUSES);
                },
            ])
            ->get();

        $scored = $companies->map(function ($company) {
            $counts = $this->scoring->counts($company);
            $responsiveness = CompanyScoringService::responsivenessPercent($counts['inquiries'], $counts['handled']);
            $trust = $this->scoring->trustScore($company);

            $company->responsiveness = $responsiveness;
            $company->responsiveness_label = CompanyScoringService::responsivenessLabel($responsiveness);
            $company->score = $trust['score'];
            $company->trust_label = $trust['label'];
            $company->trust_bar_class = $trust['bar_class'];

            return $company;
        });

        $sorted = $scored->sortBy([
            ['score', 'desc'],
            ['approved_listings', 'desc'],
            ['company_name', 'asc'],
        ])->values();

        $ranked = $sorted->map(function ($company, $index) {
            $company->rank = $index + 1;
            $company->tier = $this->tier($company->rank);

            return $company;
        });

        return view('ranking.index', [
            'companies' => $ranked,
            'verifiedCount' => $companies->where('is_verified', true)->count(),
            'averageResponsiveness' => $scored->avg('responsiveness') ?? 0,
            'totalProjects' => $companies->sum('projects_count'),
        ]);
    }

    private function tier(int $rank): string
    {
        if ($rank <= 3) {
            return 'top';
        }
        if ($rank <= 7) {
            return 'mid';
        }

        return 'base';
    }
}
