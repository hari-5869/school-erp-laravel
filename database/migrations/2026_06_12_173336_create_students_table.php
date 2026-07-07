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
    Schema::create('students', function (Blueprint $table) {
        $table->id();

        $table->string('gr_no')->unique();
        $table->string('admission_no')->unique();

        $table->string('first_name');
        $table->string('last_name')->nullable();

        $table->date('dob')->nullable();
        $table->enum('gender', ['Male', 'Female']);

        $table->string('father_name')->nullable();
        $table->string('mother_name')->nullable();

        $table->string('mobile')->nullable();
        $table->string('email')->nullable();

        $table->text('address')->nullable();

        $table->string('photo')->nullable();

        $table->string('admission_class');
        $table->string('current_class');

        $table->timestamps();
    });

    Schema::create('school_classes', function (Blueprint $table) {
        $table->id();
        $table->string('class_name');
        $table->string('section')->nullable();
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
