<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentCalendarAgencyParty extends Model
{
    protected $table = 'b0655_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'due_on', 'location_name', 'renewal_on'];

    protected $casts = ['due_on' => 'date', 'renewal_on' => 'date'];
}
