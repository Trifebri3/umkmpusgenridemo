<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];
}
