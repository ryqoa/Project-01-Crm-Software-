<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->string('guest_segment')->default('dewasa');
        });
    }

    public function down(): void
    {
        Schema::table('guests', fn (Blueprint $table) => $table->dropColumn('guest_segment'));
    }
};
