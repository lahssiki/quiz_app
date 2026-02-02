<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateAnswer extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'candidate_test_id',
        'question_id',
        'answer_id',
    ];

    public function candidateTest(): BelongsTo
    {
        return $this->belongsTo(CandidateTest::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function answer(): BelongsTo
    {
        return $this->belongsTo(Answer::class);
    }
}
