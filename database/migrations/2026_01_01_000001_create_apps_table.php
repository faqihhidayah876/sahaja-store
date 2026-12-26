<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->text('description');
            $table->string('category', 20)->default('other');
            $table->string('version', 50)->nullable();
            $table->string('download_url', 2048);
            $table->string('download_source', 20)->default('external');
            $table->string('icon_url', 2048)->nullable();
            $table->json('screenshots')->nullable();
            $table->string('license_info', 100)->nullable();
            $table->integer('size_mb')->nullable();
            $table->string('status', 20)->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('moderated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('moderated_at')->nullable();
            $table->unsignedBigInteger('download_count')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->index('status');
            $table->index('category');
            $table->index('user_id');
            $table->index(['status', 'created_at']);
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apps');
    }
};

