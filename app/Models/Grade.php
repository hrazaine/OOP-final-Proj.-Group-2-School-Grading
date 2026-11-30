<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    protected $fillable = [
        'assessment_id',
        'user_id',
        'score',
    ];

    public static function scoreFitsAssessment(int|float|string $score, Assessment $assessment): bool
    {
        $score = (float) $score;
        $maximumScore = (float) $assessment->max_score;

        return $score >= 0 && $maximumScore > 0 && $score <= $maximumScore;
    }

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
