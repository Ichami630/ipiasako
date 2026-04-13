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

            $table->foreignId("class_id")
                ->constrained("student_classes")
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId("status_id")
                ->constrained("student_statuses")
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string("regno")->unique("unique_regno");
            $table->string("surname");
            $table->string("othernames");
            $table->enum("gender", ["male","female"]);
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
