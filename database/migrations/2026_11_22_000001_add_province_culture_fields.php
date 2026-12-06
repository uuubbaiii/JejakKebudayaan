<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cultures', function (Blueprint $table) {
            $table->string('parent_slug')->nullable()->index();
            $table->string('history_title')->nullable();
            $table->text('history_text')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cultures', function (Blueprint $table) {
            $table->dropIndex(['parent_slug']);
            $table->dropColumn(['parent_slug', 'history_title', 'history_text']);
        });
    }
};
