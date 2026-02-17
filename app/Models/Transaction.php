<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    /**
     * Mass assignable attributes.
     *
     * @var array
     */
    protected $fillable = [
        'category_id',
        'user_id',
        'value',
        'date',
        'description',
    ];

    /**
     * Attribute casting.
     *
     * @var array
     */
    protected $casts = [
        'value' => 'decimal:2',
        'date' => 'date',
    ];

    /**
     * The category this transaction belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * The user that owns the transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
