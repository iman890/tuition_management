<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'classlevel',
        'school',
        'ic',
        'contact',
        'subject',
        'fee',
        'paymentstatus',
        'paymentdate',
    ];

    protected function casts(): array
    {
        return [
            'fee' => 'decimal:2',
            'paymentdate' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
