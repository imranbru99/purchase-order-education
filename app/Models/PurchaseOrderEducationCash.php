<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderEducationCash extends Model
{
    protected $table = 'b0366_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'late_fee', 'due_on', 'net_amount', 'paid_amount'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
