<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingComplianceParty extends Model
{
    protected $table = 'b0179_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'account_note', 'tax_amount', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
