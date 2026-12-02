<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_code')->unique(); // รหัสนักศึกษา
            $table->string('name');                   // ชื่อ-นามสกุล
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('major')->nullable();      // สาขา
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
