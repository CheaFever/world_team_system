<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. បង្កើត Table សម្រាប់កាលវិភាគប្រជុំថ្ងៃសៅរ៍ និងអាទិត្យ
        Schema::create('meeting_sat_sundays', function (Blueprint $table) {
            $table->id('meetting_id');
            $table->string('meetting_name');
            $table->dateTime('start');
            $table->dateTime('stop');
            $table->timestamps();
        });

        // 2. បន្ថែម Column វត្តមាន (Default 0) ទៅក្នុង Table students សម្រាប់ថ្ងៃសៅរ៍-អាទិត្យ
        Schema::table('students', function (Blueprint $table) {
            $table->integer('sat_sun_full_time')->default(0);
            $table->integer('sat_sun_absent')->default(0);
            $table->integer('sat_sun_permission')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meeting_sat_sundays');

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['sat_sun_full_time', 'sat_sun_absent', 'sat_sun_permission']);
        });
    }
};