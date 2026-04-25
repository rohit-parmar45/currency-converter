<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportData extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'report_request_id',
        'rate_date',
        'rate',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rate_date' => 'date',
            'rate'      => 'decimal:6',
        ];
    }

    /**
     * Get the report request this data belongs to.
     */
    public function reportRequest(): BelongsTo
    {
        return $this->belongsTo(ReportRequest::class);
    }
}
