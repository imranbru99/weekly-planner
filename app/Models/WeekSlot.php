<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeekSlot extends Model
{
    protected $table = 'week_slots';

    protected $fillable = ['week_theme', 'day_name', 'block', 'done', 'review'];

    protected $casts = ['done' => 'boolean'];
}
