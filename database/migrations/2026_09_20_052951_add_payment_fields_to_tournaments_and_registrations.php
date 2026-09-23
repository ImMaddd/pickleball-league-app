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
        Schema::table('tournaments', function (Blueprint $table) {
            $table->decimal('entry_fee', 10, 2)->default(1500.00)->after('max_participants');
            $table->string('payment_qr_code')->nullable()->after('entry_fee');
            $table->text('payment_instructions')->nullable()->after('payment_qr_code');
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->string('payment_reference')->nullable()->after('payment_status');
            $table->string('payment_receipt')->nullable()->after('payment_reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tournaments', function (Blueprint $table) {
            $table->dropColumn(['entry_fee', 'payment_qr_code', 'payment_instructions']);
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['payment_reference', 'payment_receipt']);
        });
    }
};
