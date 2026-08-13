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
        Schema::create('dresses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->text('description')->nullable();

            // Physical Attributes
            $table->string('size')->default('M');
            $table->string('color')->nullable();
            $table->integer('quantity')->default(1);
            $table->enum('gender', ['male', 'female', 'unisex'])->default('female');

            // Pricing (unsigned prevents negative values)
            $table->unsignedInteger('rental_price');
            $table->unsignedInteger('discount')->default(0);

            // Media Gallery
            $table->string('image')->nullable();         // Main Image
            $table->string('detail_image1')->nullable(); // Angle 1
            $table->string('detail_image2')->nullable(); // Angle 2

            // System Status
            $table->string('status')->default('available')->index();
            $table->softDeletes(); // Adds deleted_at column
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dresses');
    }
};
