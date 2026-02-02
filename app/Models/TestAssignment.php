<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * TestAssignment Model
 * 
 * Represents the assignment of a test to a candidate.
 * Tracks:
 * - Test and candidate relationship
 * - Token for public test access
 * - Status: pending → started → finished
 * - Timing: scheduled_at, started_at, finished_at
 * - Final score after test completion
 * - Mail delivery confirmations
 * 
 * @property int $id
 * @property int $test_id Foreign key to tests table
 * @property int $candidate_id Foreign key to candidates table
 * @property string $token UUID for public test link access
 * @property string $status pending|started|finished
 * @property float|null $score Final test score (0-100)
 * @property \Carbon\Carbon|null $started_at When candidate started test
 * @property \Carbon\Carbon|null $finished_at When candidate submitted test
 * @property \Carbon\Carbon|null $scheduled_at When test was scheduled
 * @property bool $confirmation_sent Whether invitation email was sent
 * @property bool $reminder_sent Whether reminder/link email was sent
 */
class TestAssignment extends Model
{
     use HasFactory;

    protected $fillable = [
        'test_id',
        'candidate_id',
        'token',
        'started_at',
        'scheduled_at',
        'finished_at',
        'status',
        'confirmation_sent',
        'reminder_sent',
        'score',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'confirmation_sent' => 'boolean',
        'reminder_sent' => 'boolean',
        'scheduled_at' => 'datetime',
    ];

    /* ================= Relations ================= */

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function answers()
{
    return $this->hasMany(TestAnswer::class);
}
}
