<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. បង្កើត Table សម្រាប់កាលវិភាគប្រជុំថ្ងៃច័ន្ទដល់ពុធ (ប្រើ meeting_name ឱ្យត្រូវនឹង Model និង Controller)
        if (!Schema::hasTable('meeting_monday_wednesdays')) {
            Schema::create('meeting_monday_wednesdays', function (Blueprint $table) {
                $table->id('meetting_id');
                $table->string('meeting_name');
                $table->dateTime('start');
                $table->dateTime('stop');
                $table->timestamps();
            });
        }

        // 2. បន្ថែម Column វត្តមាន (Default 0) ទៅក្នុង Table students ຖ້າទាន់មាន
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'mw_full_time')) {
                $table->integer('mw_full_time')->default(0);
            }
            if (!Schema::hasColumn('students', 'mw_absent')) {
                $table->integer('mw_absent')->default(0);
            }
            if (!Schema::hasColumn('students', 'mw_permission')) {
                $table->integer('mw_permission')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meeting_monday_wednesdays');

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['mw_full_time', 'mw_absent', 'mw_permission']);
        });
    }
};