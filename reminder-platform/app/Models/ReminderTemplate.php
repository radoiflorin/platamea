<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReminderTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'user_id',
        'default_recurrence_type',
        'default_recurrence_interval',
        'default_notify_before_days',
        'default_due_month',
        'default_due_day',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ReminderCategory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function translations()
    {
        return $this->hasMany(ReminderTemplateTranslation::class, 'template_id');
    }
}
