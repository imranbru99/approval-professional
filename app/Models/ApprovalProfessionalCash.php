<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalProfessionalCash extends Model
{
    protected $table = 'b0628_cash';

    protected $fillable = ['money_title', 'method_name', 'reference_code', 'chase_on', 'receipt_sent', 'late_fee'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
