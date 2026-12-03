<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentCalendarAgencyCrew extends Model
{
    protected $table = 'b0655_crew';

    protected $fillable = ['role_title', 'shift_name', 'hired_on', 'overtime_ok', 'emergency_name', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
