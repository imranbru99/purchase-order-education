<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderEducationRecord extends Model
{
    protected $table = 'b0366_record';

    protected $fillable = ['po_number', 'vendor_name', 'line_count', 'received_qty', 'opened_on', 'channel_name'];

    protected $casts = ['opened_on' => 'date'];
}
