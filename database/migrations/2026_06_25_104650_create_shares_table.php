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
        Schema::create('shares', function (Blueprint $table) {
            $table->id();
             $table->foreignId('member_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('share_no')->unique();

            $table->integer('quantity')->default(1);

            $table->decimal('share_rate', 10, 2);

            $table->decimal('total_amount', 12, 2);

            $table->date('purchase_date');

            $table->enum('status', [
                'active',
                'transferred',
                'cancelled'
            ])->default('active');

            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shares');
    }
};
