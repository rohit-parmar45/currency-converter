<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportRequest extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'currency_code',
        'range',
        'interval',
        'status',
    ];

    /**
     * Valid range-interval pairs that can be requested.
     */
    public const VALID_PAIRS = [
        'one_year'   => 'monthly',
        'six_months' => 'weekly',
        'one_month'  => 'daily',
    ];

    /**
     * Human-readable labels for range values.
     */
    public const RANGE_LABELS = [
        'one_year'   => 'One Year',
        'six_months' => 'Six Months',
        'one_month'  => 'One Month',
    ];

    /**
     * Human-readable labels for interval values.
     */
    public const INTERVAL_LABELS = [
        'monthly' => 'Monthly',
        'weekly'  => 'Weekly',
        'daily'   => 'Daily',
    ];

    /**
     * Get the user that submitted this report request.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the data points generated for this report.
     */
    public function reportData(): HasMany
    {
        return $this->hasMany(ReportData::class);
    }

    /**
     * Scope to filter only pending report requests.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to filter only completed report requests.
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', 'completed');
    }

    /**
     * Check if this report has been completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Get the human-readable range label.
     */
    public function getRangeLabelAttribute(): string
    {
        return self::RANGE_LABELS[$this->range] ?? $this->range;
    }

    /**
     * Get the human-readable interval label.
     */
    public function getIntervalLabelAttribute(): string
    {
        return self::INTERVAL_LABELS[$this->interval] ?? $this->interval;
    }
}
