<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalProfessionalSupply extends Model
{
    protected $table = 'b0628_supply';

    protected $fillable = ['item_name', 'sku_code', 'pack_qty', 'contact_name', 'contract_until', 'supply_note'];

    protected $casts = ['contract_until' => 'date'];
}
