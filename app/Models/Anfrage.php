<?php

namespace App\Models;

use App\Enums\AnfrageStatus;
use Database\Factories\AnfrageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $customer_name
 * @property string|null $customer_email
 * @property string $message
 * @property AnfrageStatus $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Anfrage extends Model
{
    /** @use HasFactory<AnfrageFactory> */
    use HasFactory;

    protected $table = 'anfragen';

    protected $fillable = [
        'customer_name',
        'customer_email',
        'message',
        'status',
    ];

    protected $attributes = [
        'status' => 'neu',
    ];

    protected function casts(): array
    {
        return [
            'status' => AnfrageStatus::class,
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
