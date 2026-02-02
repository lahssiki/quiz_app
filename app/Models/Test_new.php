<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Test extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'duration_minutes',
        'questions_count',
        'test_date',
    ];

    protected $casts = [
        'test_date' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function candidateTests(): HasMany
    {
        return $this->hasMany(CandidateTest::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TestAssignment::class);
    }

    public function question(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
