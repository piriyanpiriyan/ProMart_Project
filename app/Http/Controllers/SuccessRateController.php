<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Inquiry;
use App\Services\CompanyScoringService;

class SuccessRateController extends Controller
{
    public function __construct(private CompanyScoringService $scoring)
    {
    }

    public function index()
    {
        $data = $this->computeCompanies();

        return view('success.index', [
            'companies' => $data['companies'],
            'avgCurrent' => $data['avgCurrent'],
            'avgFuture' => $data['avgFuture'],
            'topPerformers' => $data['topPerformers'],
        ]);
    }

    public function show(Company $company)
    {
        $company->load(['category', 'projects.photos']);
        $company->loadCount([
            'approvedListings as approved_listings',
            'listings as total_listings',
            'projects as projects_count',
            'inquiries as inquiries',
            'inquiries as handled' => fn ($q) => $q->whereIn('status', Inquiry::HANDLED_STATUSES),
            'inquiries as pending_inquiries' => fn ($q) => $q->where('status', 'new'),
        ]);

        $metrics = $this->scoring->successAnalysis($company);
        $marketPosition = $this->marketPosition($company);

        return view('success.show', [
            'company' => $company,
            'factors' => $metrics['factors'],
            'currentScore' => $metrics['score'],
            'growthScore' => $metrics['growth'],
            'futureScore' => $metrics['future'],
            'summary' => $metrics['summary'],
            'marketPosition' => $marketPosition,
        ]);
    }

    private function computeCompanies(): array
    {
        $companies = Company::query()
            ->with('category')
            ->withCount([
                'approvedListings as approved_listings',
                'projects as projects_count',
                'inquiries as inquiries',
                'inquiries as handled' => fn ($q) => $q->whereIn('status', Inquiry::HANDLED_STATUSES),
                'inquiries as pending_inquiries' => fn ($q) => $q->where('status', 'new'),
            ])
            ->get();

        $data = $companies->map(function ($company) {
            $m = $this->scoring->successAnalysis($company);
            $company->currentScore = $m['score'];
            $company->futureScore = $m['future'];
            $company->growthScore = $m['growth'];
            $company->summary = $m['summary'];

            return $company;
        });

        $sorted = $data->sortByDesc('futureScore')->values();

        $companies = $sorted->map(function ($company, $index) {
            $company->rank = $index + 1;

            return $company;
        });

        return [
            'companies' => $companies,
            'avgCurrent' => (int) round($data->avg('currentScore') ?? 0),
            'avgFuture' => (int) round($data->avg('futureScore') ?? 0),
            'topPerformers' => $companies->take(3),
        ];
    }

    private function marketPosition(Company $company): array
    {
        $all = Company::query()
            ->withCount([
                'approvedListings as approved_listings',
                'projects as projects_count',
                'inquiries as inquiries',
                'inquiries as handled' => fn ($q) => $q->whereIn('status', Inquiry::HANDLED_STATUSES),
            ])
            ->get()
            ->map(function ($c) {
                $c->score = $this->scoring->successAnalysis($c)['future'];

                return $c;
            })
            ->sortByDesc('score')
            ->values();

        $total = $all->count();
        $rank = 0;

        foreach ($all as $i => $c) {
            if ($c->id === $company->id) {
                $rank = $i + 1;
                break;
            }
        }

        $tier = match (true) {
            $total > 0 && $rank <= $total / 3 => 'Top tier',
            $total > 0 && $rank <= ($total * 2) / 3 => 'Mid tier',
            default => 'Growing tier',
        };

        return ['rank' => $rank, 'total' => $total, 'tier' => $tier];
    }
}
