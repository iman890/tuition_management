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
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('classlevel');
            $table->string('school');
            $table->string('ic', 20)->unique();
            $table->string('contact', 20);
            $table->string('subject');
            $table->decimal('fee', 8, 2);
            $table->string('paymentstatus');
            $table->date('paymentdate')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
