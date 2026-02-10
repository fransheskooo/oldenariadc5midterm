<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create(table: 'students', callback: function (Blueprint $table): void {
            $table->id();
            $table->string(column: 'student_no')->unique;
            $table->string(column: 'first_name');
            $table->string(column: 'last_name');
            $table->string(column: 'email')->unique;
            $table->date(column: 'birthdate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
