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
    Schema::create('packages', function (Blueprint $table) {
        $table->id();
        // Just place the column here; it will naturally follow the 'id'
        $table->unsignedBigInteger('category_id')->nullable();

        $table->string('name');
        $table->text('description')->nullable();
        $table->integer('price');
        $table->integer('discount')->default(0);
        $table->integer('qty')->default(1);

        $table->string('image1');
        $table->string('image2')->nullable();
        $table->string('image3')->nullable();
        $table->string('image4')->nullable();
        $table->string('image5')->nullable();


$table->string('status')->default('available');
        // Relationship (optional but recommended)
        $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');

        $table->softDeletes();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // When dropping the table, foreign keys are dropped automatically
        Schema::dropIfExists('packages');
    }
};
