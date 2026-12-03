<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceMenuManagerSupply extends Model
{
    protected $table = 'b0683_supply';

    protected $fillable = ['item_name', 'pack_qty', 'preferred', 'min_order', 'contract_until', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
