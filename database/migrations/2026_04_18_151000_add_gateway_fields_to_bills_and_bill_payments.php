<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->string('gateway_provider', 50)->nullable()->after('va_status');
            $table->string('gateway_external_id', 120)->nullable()->after('gateway_provider')->index();
            $table->string('gateway_reference', 120)->nullable()->after('gateway_external_id');
            $table->json('last_gateway_payload')->nullable()->after('gateway_reference');
        });

        Schema::table('bill_payments', function (Blueprint $table) {
            $table->string('gateway_provider', 50)->nullable()->after('metode_bayar');
            $table->string('gateway_transaction_id', 120)->nullable()->after('gateway_provider')->index();
            $table->enum('reconciliation_status', ['matched', 'partial', 'overpaid', 'ignored'])->default('matched')->after('nomor_referensi');
            $table->json('gateway_payload')->nullable()->after('reconciliation_status');
        });
    }

    public function down(): void
    {
        Schema::table('bill_payments', function (Blueprint $table) {
            $table->dropColumn(['gateway_provider', 'gateway_transaction_id', 'reconciliation_status', 'gateway_payload']);
        });

        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn(['gateway_provider', 'gateway_external_id', 'gateway_reference', 'last_gateway_payload']);
        });
    }
};

