<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $fillable = ['user_id', 'type', 'person_or_label', 'amount', 'due_date', 'is_paid'];

    protected $casts = [
        'amount' => 'integer',
        'due_date' => 'date',
        'is_paid' => 'boolean',
    ];
}