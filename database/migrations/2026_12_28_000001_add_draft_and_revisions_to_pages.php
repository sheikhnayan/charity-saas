<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pages')) {
            Schema::table('pages', function (Blueprint $table) {
                if (!Schema::hasColumn('pages', 'draft_state')) {
                    $table->longText('draft_state')->nullable()->after('state');
                }
                if (!Schema::hasColumn('pages', 'published_at')) {
                    $table->timestamp('published_at')->nullable()->after('draft_state');
                }
            });
        }

        if (!Schema::hasTable('page_revisions')) {
            Schema::create('page_revisions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('page_id')->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('label', 120)->nullable();
                $table->longText('state');
                $table->boolean('is_published')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('page_revisions');

        if (Schema::hasTable('pages')) {
            Schema::table('pages', function (Blueprint $table) {
                if (Schema::hasColumn('pages', 'published_at')) {
                    $table->dropColumn('published_at');
                }
                if (Schema::hasColumn('pages', 'draft_state')) {
                    $table->dropColumn('draft_state');
                }
            });
        }
    }
};
