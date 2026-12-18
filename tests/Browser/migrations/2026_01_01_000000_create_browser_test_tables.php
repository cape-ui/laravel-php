<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('table_view_profiles', function (Blueprint $table): void {
            $table->id();
            $table->string('public_ref')->unique();
            $table->foreignId('user_id');
            $table->string('section');
            $table->string('name');
            $table->boolean('is_default')->default(false);
            $table->json('payload');
            $table->timestamps();
        });

        Schema::create('table_preferences', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id');
            $table->string('section');
            $table->string('key');
            $table->json('value');
            $table->timestamps();
            $table->unique(['user_id', 'section', 'key']);
        });
    }
};
