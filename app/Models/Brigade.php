<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brigade extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'members',
        'contacts',
        'qualification',
        'specialization',
        'status',
        'location',
        'latitude',
        'longitude'
    ];

    protected $casts = [
        'members' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    public function applications()
    {
        return $this->hasMany(Application::class, 'assigned_brigade_id');
    }

    public function getStatusLabelAttribute()
    {
        return [
            'free' => 'Свободна',
            'busy' => 'Занята',
            'on_way' => 'В пути',
            'on_site' => 'На объекте'
        ][$this->status] ?? $this->status;
    }
}
