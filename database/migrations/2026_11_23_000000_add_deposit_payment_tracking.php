<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'deposit_amount')) {
                $table->decimal('deposit_amount', 12, 2)->default(0)->after('total_amount');
            }
            // Cek juga kolom lain di file ini dengan pola if (! Schema::hasColumn('orders', 'nama_kolom'))
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            if (Schema::hasColumn('orders', 'deposit_amount')) {
                $table->dropColumn('deposit_amount');
            }
        });
    }
};