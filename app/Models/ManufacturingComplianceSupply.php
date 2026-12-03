<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingComplianceSupply extends Model
{
    protected $table = 'b0179_supply';

    protected $fillable = ['item_name', 'sku_code', 'next_delivery', 'contact_name', 'quality_ok', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
