<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Umkm extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $guarded = [];

    protected $casts = [
        'testimonials' => 'array',
        'articles' => 'array',
        'website_config' => 'array',
        'custom_form_answers' => 'array',
        'mentorship_progress' => 'integer',
        'map_x' => 'integer',
        'map_y' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'umkm_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'umkm_id');
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'umkm_id');
    }
}
