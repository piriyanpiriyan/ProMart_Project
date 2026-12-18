<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    public const STATUSES = ['new', 'contacted', 'replied', 'solved', 'closed'];

    /** Statuses that count as a handled (answered) inquiry. */
    public const HANDLED_STATUSES = ['replied', 'solved', 'closed'];

    /**
     * Allowed status transitions of the inquiry workflow:
     * new -> contacted -> replied -> solved -> closed.
     * A company reply moves an inquiry to "replied" (see InquiryController::reply).
     */
    public const TRANSITIONS = [
        'new' => ['contacted', 'solved', 'closed'],
        'contacted' => ['replied', 'solved', 'closed'],
        'replied' => ['solved', 'closed'],
        'solved' => ['closed'],
        'closed' => [],
    ];

    protected $fillable = [
        'company_id',
        'listing_id',
        'user_id',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'reply',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Whether the inquiry may move to the given status from its current one.
     */
    public function canTransitionTo(string $status): bool
    {
        return in_array($status, self::TRANSITIONS[$this->status] ?? [], true);
    }

    /**
     * Statuses the inquiry may move to next.
     *
     * @return array<int, string>
     */
    public function nextStatuses(): array
    {
        return self::TRANSITIONS[$this->status] ?? [];
    }
}