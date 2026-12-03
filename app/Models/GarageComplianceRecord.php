<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageComplianceRecord extends Model
{
    protected $table = 'b0744_record';

    protected $fillable = ['control_name', 'rule_ref', 'finding_count', 'reference_code', 'quantity_count', 'source_name'];

    protected $casts = [];
}
