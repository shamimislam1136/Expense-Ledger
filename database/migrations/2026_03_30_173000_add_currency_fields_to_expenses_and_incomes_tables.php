<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->string('currency', 3)->default('USD')->after('amount');
            $table->decimal('exchange_rate', 12, 6)->default(1)->after('currency');
        });

        Schema::table('incomes', function (Blueprint $table) {
            $table->string('currency', 3)->default('USD')->after('amount');
            $table->decimal('exchange_rate', 12, 6)->default(1)->after('currency');
        });

        DB::table('expenses')->update([
            'currency' => 'USD',
            'exchange_rate' => 1,
        ]);

        DB::table('incomes')->update([
            'currency' => 'USD',
            'exchange_rate' => 1,
        ]);
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['currency', 'exchange_rate']);
        });

        Schema::table('incomes', function (Blueprint $table) {
            $table->dropColumn(['currency', 'exchange_rate']);
        });
    }
};
