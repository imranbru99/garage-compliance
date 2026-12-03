<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageComplianceCash extends Model
{
    protected $table = 'b0744_cash';

    protected $fillable = ['payer_name', 'method_name', 'money_state', 'reference_code', 'receipt_sent', 'late_fee'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
