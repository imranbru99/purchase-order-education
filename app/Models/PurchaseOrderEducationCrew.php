<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderEducationCrew extends Model
{
    protected $table = 'b0366_crew';

    protected $fillable = ['phone_no', 'skill_name', 'overtime_ok', 'badge_code', 'emergency_name', 'hourly_rate'];

    protected $casts = ['overtime_ok' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
