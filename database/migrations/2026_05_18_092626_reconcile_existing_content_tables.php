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
        if (Schema::hasTable('folders')) {
            Schema::table('folders', function (Blueprint $table) {
                if (Schema::hasColumn('folders', 'order') && ! Schema::hasColumn('folders', 'sort_order')) {
                    $table->renameColumn('order', 'sort_order');
                }
            });

            if (! $this->hasIndex('folders', 'folders_user_id_sort_order_index')) {
                Schema::table('folders', function (Blueprint $table) {
                    $table->index(['user_id', 'sort_order']);
                });
            }
        }

        if (Schema::hasTable('chapters')) {
            Schema::table('chapters', function (Blueprint $table) {
                if (Schema::hasColumn('chapters', 'order') && ! Schema::hasColumn('chapters', 'sort_order')) {
                    $table->renameColumn('order', 'sort_order');
                }
            });

            if (! $this->hasIndex('chapters', 'chapters_course_id_sort_order_index')) {
                Schema::table('chapters', function (Blueprint $table) {
                    $table->index(['course_id', 'sort_order']);
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }

    private function hasIndex(string $table, string $index): bool
    {
        return collect(Schema::getIndexes($table))->contains(
            fn (array $existingIndex): bool => ($existingIndex['name'] ?? null) === $index,
        );
    }
};
