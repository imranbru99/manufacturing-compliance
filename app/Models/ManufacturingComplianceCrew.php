<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingComplianceCrew extends Model
{
    protected $table = 'b0179_crew';

    protected $fillable = ['role_title', 'shift_name', 'hired_on', 'hours_week', 'badge_code', 'emergency_name'];

    protected $casts = ['hired_on' => 'date'];
}
