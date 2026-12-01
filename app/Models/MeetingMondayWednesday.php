<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingMondayWednesday extends Model
{
    protected $table = 'meeting_monday_wednesdays';
    protected $primaryKey = 'meetting_id';

    protected $fillable = [
        'meeting_name',
        'start',
        'stop',
    ];
}