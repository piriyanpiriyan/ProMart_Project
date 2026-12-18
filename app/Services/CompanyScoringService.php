<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Inquiry;

/**
 * Single source of truth for the two confidence measures exposed by ProMart.lk:
 *
 *  - Trust Score (0-100): verification, approved listings, completed projects
 *    and inquiry responsiveness. Shown on the home page, search results,
 *    company profiles and the ranking leaderboard.
 *  - Success Analysis (current 0-100, growth momentum and predicted future
 *    0-100): adds market demand as a fifth factor and projects the trend.
 *
 * Every value is derived on demand from the stored platform records; no
 * external data source is used (see docs/ProMart_report_balance.md).
 */
class CompanyScoringService
{
    /** Trust score weights (maximum 100 points). */
    public const TRUST_VERIFIED_POINTS = 30;
    public const TRUST_POINTS_PER_LISTING = 10;
    public const TRUST_MAX_LISTING_POINTS = 20;
    public const TRUST_POINTS_PER_PROJECT = 15;
    public const TRUST_MAX_PROJECT_POINTS = 30;
    public const TRUST_MAX_RESPONSIVENESS_POINTS = 20;

    /** Success analysis weights (maximum 100 points). */
    public const SUCCESS_VERIFIED_POINTS = 25;
    public const SUCCESS_MAX_LISTING_POINTS = 15;
    public const SUCCESS_LISTINGS_FOR_FULL_MARKS = 5;
    public const SUCCESS_MAX_PROJECT_POINTS = 20;
    public const SUCCESS_PROJECTS_FOR_FULL_MARKS = 3;
    public const SUCCESS_MAX_RESPONSIVENESS_POINTS = 25;
    public const SUCCESS_MAX_DEMAND_POINTS = 15;
    public const SUCCESS_INQUIRIES_FOR_FULL_MARKS = 4;

    /**
     * Read the five inputs used by both scores from a Company model.
     *
     * Pre-computed withCount attributes are preferred, then eager-loaded
     * relations, and only as a last resort a database query, so that the
     * scoring never changes the result but avoids N+1 counting where possible.
     *
     * @return array{verified: bool, approved_listings: int, projects: int, inquiries: int, handled: int}
     */
    public function counts(Company $company): array
    {
        $attributes = $company->getAttributes();

        $approvedListings = $this->numericAttribute($attributes, 'approved_listings')
            ?? ($company->relationLoaded('approvedListings')
                ? $company->approvedListings->count()
                : $company->approvedListings()->count());

        $projects = $this->numericAttribute($attributes, 'projects_count')
            ?? ($company->relationLoaded('projects')
                ? $company->projects->count()
                : $company->projects()->count());

        $inquiries = $this->numericAttribute($attributes, 'inquiries')
            ?? ($company->relationLoaded('inquiries')
                ? $company->inquiries->count()
                : $company->inquiries()->count());

        $handled = $this->numericAttribute($attributes, 'handled')
            ?? ($company->relationLoaded('inquiries')
                ? $company->inquiries->whereIn('status', Inquiry::HANDLED_STATUSES)->count()
                : $company->inquiries()->whereIn('status', Inquiry::HANDLED_STATUSES)->count());

        return [
            'verified' => (bool) $company->is_verified,
            'approved_listings' => (int) $approvedListings,
            'projects' => (int) $projects,
            'inquiries' => (int) $inquiries,
            'handled' => (int) $handled,
        ];
    }

    /**
     * Trust score details for a company.
     *
     * @return array{score: int, label: string, bar_class: string}
     */
    public function trustScore(Company $company): array
    {
        $counts = $this->counts($company);
        $score = self::trustScoreFromCounts(
            $counts['verified'],
            $counts['approved_listings'],
            $counts['projects'],
            $counts['inquiries'],
            $counts['handled']
        );

        return [
            'score' => $score,
            'label' => self::trustLabel($score),
            'bar_class' => self::trustBarClass($score),
        ];
    }

    /**
     * Trust score from raw counts (0-100).
     */
    public static function trustScoreFromCounts(
        bool $verified,
        int $approvedListings,
        int $projects,
        int $inquiries,
        int $handled
    ): int {
        $approvedListings = max(0, $approvedListings);
        $projects = max(0, $projects);
        $inquiries = max(0, $inquiries);
        $handled = max(0, $handled);

        $score = $verified ? self::TRUST_VERIFIED_POINTS : 0;
        $score += min($approvedListings * self::TRUST_POINTS_PER_LISTING, self::TRUST_MAX_LISTING_POINTS);
        $score += min($projects * self::TRUST_POINTS_PER_PROJECT, self::TRUST_MAX_PROJECT_POINTS);
        $score += (int) round(self::responsivenessRatio($inquiries, $handled) * self::TRUST_MAX_RESPONSIVENESS_POINTS);

        return min($score, 100);
    }

    public static function trustLabel(int $score): string
    {
        return match (true) {
            $score >= 80 => 'Highly Trusted',
            $score >= 60 => 'Trusted',
            $score >= 40 => 'Moderate',
            default => 'New / Unverified',
        };
    }

    public static function trustBarClass(int $score): string
    {
        return match (true) {
            $score >= 80 => 'bg-success',
            $score >= 60 => 'bg-primary',
            $score >= 40 => 'bg-warning',
            default => 'bg-danger',
        };
    }

    /**
     * Success analysis for a company.
     *
     * @return array{score: int, growth: int, future: int, summary: string, factors: array<string, int>}
     */
    public function successAnalysis(Company $company): array
    {
        $counts = $this->counts($company);

        return self::successFromCounts(
            $counts['verified'],
            $counts['approved_listings'],
            $counts['projects'],
            $counts['inquiries'],
            $counts['handled']
        );
    }

    /**
     * Success analysis from raw counts.
     *
     * @return array{score: int, growth: int, future: int, summary: string, factors: array<string, int>}
     */
    public static function successFromCounts(
        bool $verified,
        int $approvedListings,
        int $projects,
        int $inquiries,
        int $handled
    ): array {
        $approvedListings = max(0, $approvedListings);
        $projects = max(0, $projects);
        $inquiries = max(0, $inquiries);
        $handled = max(0, $handled);

        $factors = [];

        // Verification (max 25)
        $verificationPoints = $verified ? self::SUCCESS_VERIFIED_POINTS : 0;
        $factors['Verification & trust'] = (int) round($verificationPoints);

        // Approved listings (max 15)
        $listingScore = min(
            $approvedListings / self::SUCCESS_LISTINGS_FOR_FULL_MARKS * self::SUCCESS_MAX_LISTING_POINTS,
            self::SUCCESS_MAX_LISTING_POINTS
        );
        $factors['Service offering'] = (int) round($listingScore);

        // Completed projects (max 20)
        $projectScore = min(
            $projects / self::SUCCESS_PROJECTS_FOR_FULL_MARKS * self::SUCCESS_MAX_PROJECT_POINTS,
            self::SUCCESS_MAX_PROJECT_POINTS
        );
        $factors['Completed works'] = (int) round($projectScore);

        // Responsiveness (max 25)
        $resp = self::responsivenessRatio($inquiries, $handled);
        $respScore = $resp * self::SUCCESS_MAX_RESPONSIVENESS_POINTS;
        $factors['Responsiveness & leads'] = (int) round($respScore);

        // Demand (max 15)
        $demandScore = min(
            $inquiries / self::SUCCESS_INQUIRIES_FOR_FULL_MARKS * self::SUCCESS_MAX_DEMAND_POINTS,
            self::SUCCESS_MAX_DEMAND_POINTS
        );
        $factors['Market demand'] = (int) round($demandScore);

        $score = (int) round(min(
            $verificationPoints + $listingScore + $projectScore + $respScore + $demandScore,
            100
        ));

        // Growth momentum -> future success prediction
        $growth = ($resp * 50) + ($verified ? 25 : 0) + min($projects * 10, 20) - 10;
        $growth = (int) round(max(-30, min(45, $growth)));
        $future = (int) round(max(5, min(100, $score + $growth)));

        $summary = match (true) {
            $future >= 80 => 'Expanding - strong momentum and credibility for sustained growth.',
            $future >= 60 => 'Stable - consistently performing with room to scale.',
            $future >= 40 => 'Developing - good foundation, needs more visibility.',
            default => 'At risk - requires stronger activity and verification.',
        };

        return [
            'score' => $score,
            'growth' => $growth,
            'future' => $future,
            'summary' => $summary,
            'factors' => $factors,
        ];
    }

    /**
     * Proportion of inquiries that have been handled (0..1).
     */
    public static function responsivenessRatio(int $inquiries, int $handled): float
    {
        if ($inquiries <= 0) {
            return 0.0;
        }

        return max(0.0, min(1.0, $handled / $inquiries));
    }

    public static function responsivenessPercent(int $inquiries, int $handled): int
    {
        return (int) round(self::responsivenessRatio($inquiries, $handled) * 100);
    }

    public static function responsivenessLabel(int $percent): string
    {
        return match (true) {
            $percent <= 0 => 'No inquiries yet',
            $percent < 40 => 'Needs improvement',
            $percent < 80 => 'Good',
            default => 'Excellent',
        };
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function numericAttribute(array $attributes, string $key): ?int
    {
        if (array_key_exists($key, $attributes) && is_numeric($attributes[$key])) {
            return (int) $attributes[$key];
        }

        return null;
    }
}
