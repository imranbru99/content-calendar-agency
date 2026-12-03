<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentCalendarAgencyRecord extends Model
{
    protected $table = 'b0655_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'billable', 'location_name', 'sequence_no'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'billable' => 'boolean'];
}
