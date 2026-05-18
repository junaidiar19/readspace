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
        if (Schema::hasTable('chapters')) {
            Schema::table('chapters', function (Blueprint $table) {
                if (! Schema::hasColumn('chapters', 'sort_order')) {
                    $table->renameColumn('order', 'sort_order');
                }

                $table->foreign('course_id')->references('id')->on('courses')->cascadeOnDelete();
                $table->index(['course_id', 'sort_order']);
            });

            return;
        }

        Schema::create('chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['course_id', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chapters');
    }
};
