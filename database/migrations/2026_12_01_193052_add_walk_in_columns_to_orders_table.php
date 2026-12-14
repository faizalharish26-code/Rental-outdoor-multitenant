<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->string('source', 20)->default('online')->after('tenant_id')->index();
            $table->string('walk_in_name', 150)->nullable()->after('source');
            $table->string('walk_in_phone', 40)->nullable()->after('walk_in_name');
            $table->string('walk_in_payment_method', 30)->nullable()->after('walk_in_phone');
            $table->text('walk_in_notes')->nullable()->after('walk_in_payment_method');
            $table->foreignId('created_by_user_id')->nullable()->after('walk_in_notes')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('created_by_user_id');
            $table->dropIndex(['source']);
            $table->dropColumn([
                'source',
                'walk_in_name',
                'walk_in_phone',
                'walk_in_payment_method',
                'walk_in_notes',
            ]);
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }
};
