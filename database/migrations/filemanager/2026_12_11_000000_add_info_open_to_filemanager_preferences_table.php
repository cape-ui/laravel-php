<?php

declare(strict_types=1);

use CapeUi\Laravel\FileManager\FileManager;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(FileManager::table('preferences'), function (Blueprint $table): void {
            $table->boolean('info_open')->default(true)->after('info_width');
        });
    }

    public function down(): void
    {
        Schema::table(FileManager::table('preferences'), function (Blueprint $table): void {
            $table->dropColumn('info_open');
        });
    }
};
