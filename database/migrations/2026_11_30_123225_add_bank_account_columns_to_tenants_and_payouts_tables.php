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
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('payout_bank_name', 100)->nullable()->after('status');
            $table->string('payout_account_number', 50)->nullable()->after('payout_bank_name');
            $table->string('payout_account_holder', 150)->nullable()->after('payout_account_number');
        });

        Schema::table('tenant_payouts', function (Blueprint $table) {
            $table->string('bank_name', 100)->nullable()->after('amount');
            $table->string('account_number', 50)->nullable()->after('bank_name');
            $table->string('account_holder', 150)->nullable()->after('account_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenant_payouts', function (Blueprint $table) {
            $table->dropColumn(['bank_name', 'account_number', 'account_holder']);
        });

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['payout_bank_name', 'payout_account_number', 'payout_account_holder']);
        });
    }
};
