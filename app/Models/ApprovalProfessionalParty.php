<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalProfessionalParty extends Model
{
    protected $table = 'b0628_party';

    protected $fillable = ['account_name', 'contact_name', 'reference_code', 'quantity_count', 'money_amount', 'window_end'];

    protected $casts = ['money_amount' => 'decimal:2', 'window_end' => 'datetime'];
}
