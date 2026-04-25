<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserCurrency extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'currency_code',
    ];

    /**
     * Get the user that owns this currency selection.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
