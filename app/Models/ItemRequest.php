<?php

namespace App\Models;

use App\Enums\ItemRequestStatus;
use Database\Factories\ItemRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'department_id', 'status', 'requested_at', 'decided_by', 'decided_at', 'notes', 'decision_notes'])]
class ItemRequest extends Model
{
    /** @use HasFactory<ItemRequestFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => ItemRequestStatus::class,
            'requested_at' => 'datetime',
            'decided_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(ItemRequestLine::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', ItemRequestStatus::Pending);
    }
}
