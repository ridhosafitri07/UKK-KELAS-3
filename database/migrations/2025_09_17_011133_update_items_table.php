<?php
// database/migrations/2025_01_01_000004_update_items_table.php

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
        Schema::table('items', function (Blueprint $table) {
            // Rename columns to match the database design
            $table->renameColumn('title', 'nama_item');
            $table->renameColumn('description', 'deskripsi');
            
            // Add new columns
            $table->string('lokasi', 200)->after('deskripsi');
            $table->binary('foto')->nullable()->after('lokasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->renameColumn('nama_item', 'title');
            $table->renameColumn('deskripsi', 'description');
            $table->dropColumn(['lokasi', 'foto']);
        });
    }
};