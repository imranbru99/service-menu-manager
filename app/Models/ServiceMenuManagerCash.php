<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceMenuManagerCash extends Model
{
    protected $table = 'b0683_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'reference_code', 'chase_on', 'receipt_sent'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
