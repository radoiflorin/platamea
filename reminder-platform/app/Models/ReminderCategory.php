<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReminderCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'icon',
        'is_system',
        'is_active',
        'user_id',
    ];

    protected $casts = [
        'is_system' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function translations()
    {
        return $this->hasMany(ReminderCategoryTranslation::class, 'category_id');
    }

    public function templates()
    {
        return $this->hasMany(ReminderTemplate::class, 'category_id');
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class, 'category_id');
    }
}
