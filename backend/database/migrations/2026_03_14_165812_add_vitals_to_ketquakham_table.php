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
        Schema::table('ketquakham', function (Blueprint $table) {
            $table->decimal('CanNang', 5, 2)->nullable();
            $table->integer('ChieuCao')->nullable();
            $table->string('HuyetAp', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ketquakham', function (Blueprint $table) {
            //
        });
    }
};
