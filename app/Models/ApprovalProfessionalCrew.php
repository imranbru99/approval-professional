<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalProfessionalCrew extends Model
{
    protected $table = 'b0628_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'phone_no', 'review_on', 'badge_code'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
