<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderEducationDiary extends Model
{
    protected $table = 'b0366_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'entry_body', 'witness_name', 'minutes_spent', 'next_step'];

    protected $casts = ['closed_flag' => 'boolean'];
}
