<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceMenuManagerParty extends Model
{
    protected $table = 'b0683_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'handler_name', 'window_start', 'window_end'];

    protected $casts = ['window_start' => 'datetime', 'window_end' => 'datetime'];
}
