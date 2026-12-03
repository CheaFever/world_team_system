<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('student_ID')->nullable()->change();
            $table->string('name_khmer')->nullable()->change();
            $table->string('name_english')->nullable()->change();
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->change();
            $table->date('date_of_birth')->nullable()->change();
        });
    }

    public function down(): void
    {
        //
    }
};