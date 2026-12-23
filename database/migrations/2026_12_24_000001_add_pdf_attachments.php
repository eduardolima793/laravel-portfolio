<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['projects', 'posts'] as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->string('attachment_path')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (['projects', 'posts'] as $name) {
            Schema::table($name, function (Blueprint $table): void {
                $table->dropColumn('attachment_path');
            });
        }
    }
};
