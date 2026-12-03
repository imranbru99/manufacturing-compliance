<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingComplianceDiary extends Model
{
    protected $table = 'b0179_diary';

    protected $fillable = ['next_step', 'diary_note', 'happened_on', 'happened_at', 'severity', 'cost_impact'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
