<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalProfessionalRecord extends Model
{
    protected $table = 'b0628_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'fee_amount', 'billable', 'approved_flag'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'fee_amount' => 'decimal:2', 'billable' => 'boolean', 'approved_flag' => 'boolean'];
}
