<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidate extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'category_id',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function candidateTests(): HasMany
    {
        return $this->hasMany(CandidateTest::class);
    }
    public function assignments()
{
    return $this->hasMany(TestAssignment::class);
}
}
