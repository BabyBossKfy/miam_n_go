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
        Schema::create('reviews', function (Blueprint $table) {
            $table->bigIncrements('id_reviews');

            $table->unsignedBigInteger('id_customers');
            $table->unsignedBigInteger('id_partners')->nullable();

            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();

            $table->string('status', 50)->default('PUBLISHED');
            $table->string('state', 50)->nullable();

            $table->timestamp('created_at')->nullable();
            $table->string('created_by', 250)->nullable();

            $table->timestamp('updated_at')->nullable();
            $table->string('updated_by', 250)->nullable();

            $table->softDeletes();
            $table->string('deleted_by', 50)->nullable();

            $table->foreign('id_customers')
                ->references('id_customers')
                ->on('customers')
                ->cascadeOnDelete();

            $table->foreign('id_partners')
                ->references('id_partners')
                ->on('partners')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
