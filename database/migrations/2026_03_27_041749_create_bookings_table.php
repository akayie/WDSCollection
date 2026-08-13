<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('dress_id')->nullable()->constrained();
        $table->foreignId('package_id')->nullable()->constrained();
        $table->string('customer_name');
        $table->string('customer_phone');
        $table->string('customer_email');
        $table->date('booking_date');
        $table->date('return_date')->nullable();
        $table->date('pickup_date')->nullable();
        $table->decimal('total_amount', 12, 2);
        $table->decimal('deposit_amount', 12, 2)->default(0);
        $table->string('transaction_id')->nullable();
        $table->string('status')->default('pending');

        // Remove the ->after('status') part here!
$table->string('payment_status')->default('unpaid'); // Added this
$table->string('payment_receipt')->nullable(); // <--- ADD THIS LINE
       $table->string('item_type')->nullable();
        $table->text('note')->nullable();

        $table->timestamps();
        $table->softDeletes();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }

};
