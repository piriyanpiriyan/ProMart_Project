<?php

namespace Tests\Unit;

use App\Services\CompanyScoringService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CompanyScoringServiceTest extends TestCase
{
    // ---------------------------------------------------------------------
    // Trust score
    // ---------------------------------------------------------------------

    public function test_trust_score_is_zero_for_a_brand_new_unverified_company(): void
    {
        $score = CompanyScoringService::trustScoreFromCounts(false, 0, 0, 0, 0);

        $this->assertSame(0, $score);
        $this->assertSame('New / Unverified', CompanyScoringService::trustLabel($score));
        $this->assertSame('bg-danger', CompanyScoringService::trustBarClass($score));
    }

    public function test_verification_alone_awards_30_points(): void
    {
        $this->assertSame(30, CompanyScoringService::trustScoreFromCounts(true, 0, 0, 0, 0));
        $this->assertSame(0, CompanyScoringService::trustScoreFromCounts(false, 0, 0, 0, 0));
    }

    public function test_approved_listings_award_10_points_each_up_to_20(): void
    {
        $this->assertSame(10, CompanyScoringService::trustScoreFromCounts(false, 1, 0, 0, 0));
        $this->assertSame(20, CompanyScoringService::trustScoreFromCounts(false, 2, 0, 0, 0));
        $this->assertSame(20, CompanyScoringService::trustScoreFromCounts(false, 5, 0, 0, 0));
        $this->assertSame(20, CompanyScoringService::trustScoreFromCounts(false, 50, 0, 0, 0));
    }

    public function test_completed_projects_award_15_points_each_up_to_30(): void
    {
        $this->assertSame(15, CompanyScoringService::trustScoreFromCounts(false, 0, 1, 0, 0));
        $this->assertSame(30, CompanyScoringService::trustScoreFromCounts(false, 0, 2, 0, 0));
        $this->assertSame(30, CompanyScoringService::trustScoreFromCounts(false, 0, 4, 0, 0));
    }

    public function test_responsiveness_awards_up_to_20_points_as_a_proportion_of_handled_inquiries(): void
    {
        // 0 handled of 3 -> 0 points
        $this->assertSame(0, CompanyScoringService::trustScoreFromCounts(false, 0, 0, 3, 0));

        // 1 handled of 2 -> 50% -> 10 points
        $this->assertSame(10, CompanyScoringService::trustScoreFromCounts(false, 0, 0, 2, 1));

        // 1 handled of 3 -> 33.3% -> round(6.67) = 7 points
        $this->assertSame(7, CompanyScoringService::trustScoreFromCounts(false, 0, 0, 3, 1));

        // all handled -> 20 points
        $this->assertSame(20, CompanyScoringService::trustScoreFromCounts(false, 0, 0, 4, 4));
    }

    public function test_trust_score_combines_all_factors(): void
    {
        // verified (30) + 2 listings (20) + 2 projects (30) + 2/3 handled (13) = 93
        $score = CompanyScoringService::trustScoreFromCounts(true, 2, 2, 3, 2);
        $this->assertSame(93, $score);
        $this->assertSame('Highly Trusted', CompanyScoringService::trustLabel($score));
        $this->assertSame('bg-success', CompanyScoringService::trustBarClass($score));
    }

    public function test_trust_score_is_capped_at_100(): void
    {
        $score = CompanyScoringService::trustScoreFromCounts(true, 10, 10, 10, 10);

        $this->assertSame(100, $score);
    }

    public function test_trust_score_never_exceeds_100_or_drops_below_zero_with_bad_counts(): void
    {
        $this->assertSame(0, CompanyScoringService::trustScoreFromCounts(false, -5, -2, -1, -3));
        $this->assertSame(100, CompanyScoringService::trustScoreFromCounts(true, 99, 99, 5, 99));
    }

    #[DataProvider('trustLabelProvider')]
    public function test_trust_labels_and_colours_follow_the_documented_thresholds(int $score, string $label, string $bar): void
    {
        $this->assertSame($label, CompanyScoringService::trustLabel($score));
        $this->assertSame($bar, CompanyScoringService::trustBarClass($score));
    }

    public static function trustLabelProvider(): array
    {
        return [
            [0, 'New / Unverified', 'bg-danger'],
            [39, 'New / Unverified', 'bg-danger'],
            [40, 'Moderate', 'bg-warning'],
            [59, 'Moderate', 'bg-warning'],
            [60, 'Trusted', 'bg-primary'],
            [79, 'Trusted', 'bg-primary'],
            [80, 'Highly Trusted', 'bg-success'],
            [100, 'Highly Trusted', 'bg-success'],
        ];
    }

    // ---------------------------------------------------------------------
    // Responsiveness helpers
    // ---------------------------------------------------------------------

    public function test_responsiveness_ratio_and_percent(): void
    {
        $this->assertSame(0.0, CompanyScoringService::responsivenessRatio(0, 0));
        $this->assertSame(0.0, CompanyScoringService::responsivenessRatio(0, 5));
        $this->assertSame(0.5, CompanyScoringService::responsivenessRatio(2, 1));
        $this->assertSame(1.0, CompanyScoringService::responsivenessRatio(2, 2));
        $this->assertSame(1.0, CompanyScoringService::responsivenessRatio(2, 9));
        $this->assertSame(0.0, CompanyScoringService::responsivenessRatio(2, -1));

        $this->assertSame(0, CompanyScoringService::responsivenessPercent(0, 0));
        $this->assertSame(50, CompanyScoringService::responsivenessPercent(2, 1));
        $this->assertSame(67, CompanyScoringService::responsivenessPercent(3, 2));
        $this->assertSame(100, CompanyScoringService::responsivenessPercent(3, 3));
    }

    public function test_responsiveness_labels(): void
    {
        $this->assertSame('No inquiries yet', CompanyScoringService::responsivenessLabel(0));
        $this->assertSame('Needs improvement', CompanyScoringService::responsivenessLabel(1));
        $this->assertSame('Needs improvement', CompanyScoringService::responsivenessLabel(39));
        $this->assertSame('Good', CompanyScoringService::responsivenessLabel(40));
        $this->assertSame('Good', CompanyScoringService::responsivenessLabel(79));
        $this->assertSame('Excellent', CompanyScoringService::responsivenessLabel(80));
        $this->assertSame('Excellent', CompanyScoringService::responsivenessLabel(100));
    }

    // ---------------------------------------------------------------------
    // Success analysis
    // ---------------------------------------------------------------------

    public function test_success_analysis_factors_have_the_documented_maximums(): void
    {
        $result = CompanyScoringService::successFromCounts(true, 5, 3, 4, 4);

        $this->assertSame([
            'Verification & trust' => 25,
            'Service offering' => 15,
            'Completed works' => 20,
            'Responsiveness & leads' => 25,
            'Market demand' => 15,
        ], $result['factors']);

        $this->assertSame(100, $result['score']);
        $this->assertSame(45, $result['growth']);
        $this->assertSame(100, $result['future']);
        $this->assertStringStartsWith('Expanding', $result['summary']);
    }

    public function test_success_analysis_is_all_zero_for_an_inactive_new_unverified_company(): void
    {
        $result = CompanyScoringService::successFromCounts(false, 0, 0, 0, 0);

        $this->assertSame(0, $result['score']);
        $this->assertSame(array_fill_keys([
            'Verification & trust',
            'Service offering',
            'Completed works',
            'Responsiveness & leads',
            'Market demand',
        ], 0), $result['factors']);

        // growth = 0 + 0 + 0 - 10 = -10; future clamped to minimum 5
        $this->assertSame(-10, $result['growth']);
        $this->assertSame(5, $result['future']);
        $this->assertStringStartsWith('At risk', $result['summary']);
    }

    public function test_success_analysis_scores_partial_contributions(): void
    {
        // verified 25; listings 2/5*15=6; projects 1/3*20=6.67; resp 1/2*25=12.5; demand 2/4*15=7.5
        // raw total 57.67 -> 58
        $result = CompanyScoringService::successFromCounts(true, 2, 1, 2, 1);

        $this->assertSame(58, $result['score']);
        $this->assertSame(25, $result['factors']['Verification & trust']);
        $this->assertSame(6, $result['factors']['Service offering']);
        $this->assertSame(7, $result['factors']['Completed works']);
        $this->assertSame(13, $result['factors']['Responsiveness & leads']);
        $this->assertSame(8, $result['factors']['Market demand']);

        // growth = 0.5*50 + 25 + min(10,20) - 10 = 50 -> clamped to 45
        $this->assertSame(45, $result['growth']);
        $this->assertSame(100, $result['future']);
    }

    public function test_success_analysis_future_score_never_exceeds_100_or_drops_below_5(): void
    {
        $high = CompanyScoringService::successFromCounts(true, 5, 3, 4, 4);
        $this->assertSame(100, $high['future']);

        $low = CompanyScoringService::successFromCounts(false, 0, 0, 0, 0);
        $this->assertSame(5, $low['future']);
    }

    public function test_success_analysis_summary_thresholds(): void
    {
        // verified only: score 25, growth 15, future 40 -> Developing
        $developing = CompanyScoringService::successFromCounts(true, 0, 0, 0, 0);
        $this->assertSame(40, $developing['future']);
        $this->assertStringStartsWith('Developing', $developing['summary']);

        // verified + 2 projects: score 38, growth 35, future 73 -> Stable
        $stable = CompanyScoringService::successFromCounts(true, 0, 2, 0, 0);
        $this->assertSame(73, $stable['future']);
        $this->assertStringStartsWith('Stable', $stable['summary']);

        // verified + 3 projects: score 45, growth 35, future 80 -> Expanding
        $expanding = CompanyScoringService::successFromCounts(true, 0, 3, 0, 0);
        $this->assertSame(80, $expanding['future']);
        $this->assertStringStartsWith('Expanding', $expanding['summary']);

        // unverified, no data: future 5 -> At risk
        $atRisk = CompanyScoringService::successFromCounts(false, 0, 0, 0, 0);
        $this->assertStringStartsWith('At risk', $atRisk['summary']);
    }

    public function test_success_analysis_growth_momentum_is_clamped_between_minus_30_and_45(): void
    {
        $this->assertSame(45, CompanyScoringService::successFromCounts(true, 5, 3, 4, 4)['growth']);
        $this->assertSame(-10, CompanyScoringService::successFromCounts(false, 0, 0, 0, 0)['growth']);
        // unverified, 0 projects, 0 handled: -10 ; adding projects adds 10 each up to 20
        $this->assertSame(0, CompanyScoringService::successFromCounts(false, 0, 1, 0, 0)['growth']);
        $this->assertSame(10, CompanyScoringService::successFromCounts(false, 0, 2, 0, 0)['growth']);
        $this->assertSame(10, CompanyScoringService::successFromCounts(false, 0, 9, 0, 0)['growth']);
    }

    public function test_success_analysis_ignores_negative_counts(): void
    {
        $result = CompanyScoringService::successFromCounts(false, -3, -1, -2, -4);

        $this->assertSame(0, $result['score']);
        $this->assertSame(5, $result['future']);
    }
}
