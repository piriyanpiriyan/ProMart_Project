<?php

namespace Tests\Unit;

use App\Models\Inquiry;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class InquiryWorkflowTest extends TestCase
{
    public function test_supported_statuses_are_declared(): void
    {
        $this->assertSame(['new', 'contacted', 'replied', 'solved', 'closed'], Inquiry::STATUSES);
        $this->assertSame(['replied', 'solved', 'closed'], Inquiry::HANDLED_STATUSES);
    }

    #[DataProvider('transitionProvider')]
    public function test_allowed_transitions(string $from, string $to, bool $allowed): void
    {
        $inquiry = new Inquiry(['status' => $from]);

        $this->assertSame($allowed, $inquiry->canTransitionTo($to));
    }

    public static function transitionProvider(): array
    {
        return [
            // from new
            ['new', 'contacted', true],
            ['new', 'solved', true],
            ['new', 'closed', true],
            ['new', 'replied', false],
            ['new', 'new', false],
            ['new', 'bogus', false],

            // from contacted
            ['contacted', 'replied', true],
            ['contacted', 'solved', true],
            ['contacted', 'closed', true],
            ['contacted', 'contacted', false],
            ['contacted', 'new', false],

            // from replied
            ['replied', 'solved', true],
            ['replied', 'closed', true],
            ['replied', 'contacted', false],
            ['replied', 'new', false],
            ['replied', 'replied', false],

            // from solved
            ['solved', 'closed', true],
            ['solved', 'replied', false],
            ['solved', 'contacted', false],
            ['solved', 'new', false],

            // from closed: terminal state
            ['closed', 'new', false],
            ['closed', 'contacted', false],
            ['closed', 'replied', false],
            ['closed', 'solved', false],
            ['closed', 'closed', false],

            // unknown current status
            ['unknown', 'contacted', false],
        ];
    }

    public function test_next_statuses_returns_the_transition_row(): void
    {
        $this->assertSame(['contacted', 'solved', 'closed'], (new Inquiry(['status' => 'new']))->nextStatuses());
        $this->assertSame(['replied', 'solved', 'closed'], (new Inquiry(['status' => 'contacted']))->nextStatuses());
        $this->assertSame(['solved', 'closed'], (new Inquiry(['status' => 'replied']))->nextStatuses());
        $this->assertSame(['closed'], (new Inquiry(['status' => 'solved']))->nextStatuses());
        $this->assertSame([], (new Inquiry(['status' => 'closed']))->nextStatuses());
        $this->assertSame([], (new Inquiry(['status' => 'unknown']))->nextStatuses());
    }

    public function test_handled_statuses_are_a_subset_of_all_statuses(): void
    {
        foreach (Inquiry::HANDLED_STATUSES as $status) {
            $this->assertContains($status, Inquiry::STATUSES);
        }
    }
}
