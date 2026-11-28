<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('destination_countries')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('country', 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('country');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('destination_countries');
        });
    }
};
