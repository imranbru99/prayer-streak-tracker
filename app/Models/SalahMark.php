<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalahMark extends Model
{
    protected $table = 'salah_marks';

    protected $fillable = ['day_label', 'prayed_on', 'fajr_state', 'dhuhr_state', 'asr_state', 'maghrib_state', 'isha_state', 'on_time_count', 'note'];

    protected $casts = ['prayed_on' => 'date'];
}
