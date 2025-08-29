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
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
        $table->string('address');
        $table->string('contact');
        $table->text('description');
        $table->enum('status', ['Pending', 'Assigned', 'Completed'])->default('Pending');
        $table->foreignId('assigned_technician_id')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamps();
    });
}
public function down(): void
{
    Schema::dropIfExists('tickets');
}

};
