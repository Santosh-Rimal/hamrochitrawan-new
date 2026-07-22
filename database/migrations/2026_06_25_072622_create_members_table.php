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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('address')->nullable();
            $table->string('phonenumber')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_employee')->default(0);
            $table->string('membership_no')->unique()->nullable();
            $table->string('citizenship_no')->unique()->nullable(); 
            $table->enum('gender', ['male', 'female', 'other'])->nullable(); 
            $table->string('occupation')->nullable(); 
            $table->date('joined_date')->nullable(); 
            $table->decimal('share_amount', 12, 2)->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
