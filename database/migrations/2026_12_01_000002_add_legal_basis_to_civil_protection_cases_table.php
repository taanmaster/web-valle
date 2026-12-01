<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('civil_protection_cases', function (Blueprint $table) {
            $table->text('payment_order_legal_basis')->nullable()->after('payment_order_concept');
        });
    }

    public function down(): void
    {
        Schema::table('civil_protection_cases', function (Blueprint $table) {
            $table->dropColumn('payment_order_legal_basis');
        });
    }
};
