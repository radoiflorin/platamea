<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReminderTemplateTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'locale',
        'title',
        'description',
    ];

    public function template()
    {
        return $this->belongsTo(ReminderTemplate::class);
    }
}
