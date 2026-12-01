<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('civil_protection_procedures', function (Blueprint $table) {
            $table->text('notice')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('civil_protection_procedures', function (Blueprint $table) {
            $table->dropColumn('notice');
        });
    }
};
