<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageComplianceParty extends Model
{
    protected $table = 'b0744_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'channel_name', 'condition_note', 'sequence_no'];

    protected $casts = ['due_on' => 'date'];
}
