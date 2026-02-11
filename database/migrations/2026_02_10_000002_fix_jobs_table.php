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
        // If jobs table doesn't exist create it with expected columns
        if (!Schema::hasTable('jobs')) {
            Schema::create('jobs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('title');
                $table->string('company')->nullable();
                $table->string('location')->nullable();
                $table->text('description')->nullable();
                $table->string('salary')->nullable();
                $table->timestamps();
            });
            return;
        }

        // If table exists, ensure required columns are present
        if (!Schema::hasColumn('jobs', 'user_id')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            });
        }

        if (!Schema::hasColumn('jobs', 'title')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->string('title')->nullable()->after('user_id');
            });
        }

        if (!Schema::hasColumn('jobs', 'company')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->string('company')->nullable()->after('title');
            });
        }

        if (!Schema::hasColumn('jobs', 'location')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->string('location')->nullable()->after('company');
            });
        }

        if (!Schema::hasColumn('jobs', 'description')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->text('description')->nullable()->after('location');
            });
        }

        if (!Schema::hasColumn('jobs', 'salary')) {
            Schema::table('jobs', function (Blueprint $table) {
                $table->string('salary')->nullable()->after('description');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Don't drop user data in rollback; only drop if we created the table here.
        if (Schema::hasTable('jobs')) {
            // no-op: keep existing jobs table intact on rollback
        }
    }
};
