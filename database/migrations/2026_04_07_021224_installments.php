<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Logging\OpenTestReporting\Status;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('installments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('financing_application_id')->constrained('financing_applications');
            $table->integer('installment_number');
            $table->date('jatuh_tempo');
            $table->bigInteger('nominal_pokok');
            $table->bigInteger('nominal_bunga');
            $table->bigInteger('total_cicilan');
            $table->enum('status', ['paid', 'unpaid']);
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installments');
    }
};
