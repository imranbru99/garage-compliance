<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageComplianceDiary extends Model
{
    protected $table = 'b0744_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'attachment_ref', 'public_flag', 'diary_note', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
