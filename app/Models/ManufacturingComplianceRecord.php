<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingComplianceRecord extends Model
{
    protected $table = 'b0179_record';

    protected $fillable = ['control_name', 'rule_ref', 'checked_on', 'qty_good', 'reference_code', 'window_start'];

    protected $casts = ['checked_on' => 'date', 'window_start' => 'datetime'];
}
