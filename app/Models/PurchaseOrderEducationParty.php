<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderEducationParty extends Model
{
    protected $table = 'b0366_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'enrolled_on', 'balance_due', 'external_ref'];

    protected $casts = ['enrolled_on' => 'date', 'balance_due' => 'decimal:2'];
}
