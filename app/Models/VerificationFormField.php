<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerificationFormField extends Model
{
    protected $guarded = [];

    protected $casts = [
        'options' => 'array',
        'required' => 'boolean',
        'active' => 'boolean',
        'sort_order' => 'integer',
    ];
}
