<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalProfessionalDiary extends Model
{
    protected $table = 'b0628_diary';

    protected $fillable = ['location_name', 'entry_body', 'severity', 'minutes_spent', 'happened_on', 'happened_at'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}
