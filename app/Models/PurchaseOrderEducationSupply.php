<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderEducationSupply extends Model
{
    protected $table = 'b0366_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'pack_qty', 'lead_days', 'preferred', 'min_order'];

    protected $casts = ['preferred' => 'boolean'];
}
