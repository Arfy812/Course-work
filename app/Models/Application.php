<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'address',
        'latitude',
        'longitude',
        'contact_fio',
        'contact_phone',
        'contact_email',
        'description',
        'photos',
        'status',
        'priority',
        'assigned_brigade_id',
        'status_history'
    ];

    protected $casts = [
        'photos' => 'array',
        'status_history' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function brigade()
    {
        return $this->belongsTo(Brigade::class, 'assigned_brigade_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function getStatusLabelAttribute()
    {
        return [
            'new' => 'Новая',
            'assigned' => 'Назначена',
            'in_progress' => 'В работе',
            'completed' => 'Выполнена'
        ][$this->status] ?? $this->status;
    }

    public function getPriorityLabelAttribute()
    {
        return [
            'low' => 'Низкий',
            'medium' => 'Средний',
            'high' => 'Высокий'
        ][$this->priority] ?? $this->priority;
    }
}
