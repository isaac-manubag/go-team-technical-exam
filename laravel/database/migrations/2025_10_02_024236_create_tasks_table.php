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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->text('statement');
            $table->boolean('is_completed')->default(false);
            $table->date('task_date');
            $table->integer('sort_order')->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();

            // index the task_date and sort_order columns because it's used in the query most of the time
            $table->index(['task_date', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
