<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageComplianceSupply extends Model
{
    protected $table = 'b0744_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'last_cost', 'min_order', 'supply_note', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
