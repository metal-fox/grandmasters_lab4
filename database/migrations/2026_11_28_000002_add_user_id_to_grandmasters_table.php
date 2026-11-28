<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grandmasters', function (Blueprint $table) {
            // Ключ user_id для связи с таблицей users (кто добавил объект).
            // nullable — у объектов, добавленных до появления пользователей, владельца пока нет.
            $table->foreignId('user_id')->nullable()->after('id')
                ->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('grandmasters', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
