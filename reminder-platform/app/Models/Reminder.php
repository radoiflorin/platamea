<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'due_date',
        'recurrence_type',
        'recurrence_interval',
        'notify_before_days',
        'second_notify_before_days',
        'notification_channel',
        'timezone',
        'is_active',
        'completed_at',
        'last_notified_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'is_active' => 'boolean',
        'last_notified_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(ReminderCategory::class);
    }

    public function notifications()
    {
        return $this->hasMany(ReminderNotification::class);
    }

    public function share()
    {
        return $this->hasOne(ReminderShare::class);
    }
}
