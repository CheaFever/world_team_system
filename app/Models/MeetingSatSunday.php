<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingSatSunday extends Model
{
    use HasFactory;

    // កំណត់ឈ្មោះ Table ឱ្យត្រូវទៅនឹង Database របស់អ្នក
    protected $table = 'meeting_sat_sundays';

    // កំណត់ Primary Key ឱ្យត្រូវជាមួយ Column ក្នុង Table (meetting_id)
    protected $primaryKey = 'meetting_id';

    protected $fillable = [
        'meetting_name',
        'start',
        'stop',
    ];
}