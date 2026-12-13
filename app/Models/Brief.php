<?php

namespace App\Models;

use App\Briefs\BriefData;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $anfrage_id
 * @property string $summary
 * @property list<string> $goals
 * @property list<array{title: string, priority: string}> $features
 * @property list<string> $open_questions
 * @property list<string> $risks
 * @property int $effort_min_days
 * @property int $effort_max_days
 * @property string $generator
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
class Brief extends Model
{
    protected $fillable = [
        'summary',
        'goals',
        'features',
        'open_questions',
        'risks',
        'effort_min_days',
        'effort_max_days',
        'generator',
    ];

    protected function casts(): array
    {
        return [
            'goals' => 'array',
            'features' => 'array',
            'open_questions' => 'array',
            'risks' => 'array',
            'effort_min_days' => 'integer',
            'effort_max_days' => 'integer',
        ];
    }

    /** @return BelongsTo<Anfrage, $this> */
    public function anfrage(): BelongsTo
    {
        return $this->belongsTo(Anfrage::class);
    }

    public function toData(): BriefData
    {
        return BriefData::fromArray($this->only([
            'summary', 'goals', 'features', 'open_questions', 'risks', 'effort_min_days', 'effort_max_days',
        ]));
    }
}
