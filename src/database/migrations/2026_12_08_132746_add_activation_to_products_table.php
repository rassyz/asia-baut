<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_active')->default(false);
            $table->timestamp('activated_at')->nullable();
            $table->date('purchase_date')->nullable()->change();
        });

        DB::table('products')->update([
            'is_active' => true,
            'activated_at' => DB::raw('purchase_date'),
        ]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'activated_at']);
            $table->date('purchase_date')->nullable(false)->change();
        });
    }
};
