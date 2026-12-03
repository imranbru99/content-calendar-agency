<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0655_crew', function (Blueprint $table) {
            $table->id();
            $table->string('role_title');
            $table->string('shift_name');
            $table->date('hired_on')->nullable();
            $table->boolean('overtime_ok')->default(false);
            $table->string('emergency_name');
            $table->string('language_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0655_crew');
    }
};
