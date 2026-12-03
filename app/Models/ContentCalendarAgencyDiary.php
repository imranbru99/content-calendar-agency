<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentCalendarAgencyDiary extends Model
{
    protected $table = 'b0655_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'entry_body', 'attachment_ref', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date'];
}
