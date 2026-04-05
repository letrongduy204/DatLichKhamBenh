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
        Schema::table('benhnhan', function (Blueprint $table) {
            $table->string('NhomMau', 10)->nullable();
            $table->text('DiUng')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('benhnhan', function (Blueprint $table) {
            //
        });
    }
};
