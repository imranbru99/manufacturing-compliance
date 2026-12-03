<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingComplianceCash extends Model
{
    protected $table = 'b0179_cash';

    protected $fillable = ['payer_name', 'issued_on', 'net_amount', 'paid_amount', 'reference_code', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
