<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Category extends Model
{
    /**
     * Possible values for `type`.
     */
    public const TYPE_INCOME = 'income';
    public const TYPE_EXPENSE = 'expense';

    /**
     * The attributes that are mass assignable.
     *
     * - `type`: string, either 'income' or 'expense'
     * - `supplier`: string
     * - `name`: string
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'type',
        'supplier',
        'name',
    ];

    /**
     * Attribute type casting.
     *
     * @var array
     */
    protected $casts = [
        'user_id' => 'integer',
        'type' => 'string',
        'supplier' => 'string',
        'name' => 'string',
    ];

    /**
     * The user that owns the category.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
