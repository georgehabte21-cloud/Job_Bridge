<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_listing_id')
                ->constrained('job_listings')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->string('cv_path');
            $table->string('cv_original_name', 255);
            $table->text('cover_letter')->nullable();
            $table->string('status', 30)
                ->default('pending');
            $table->timestamp('applied_at');
            $table->timestamps();

            $table->unique(
                ['job_listing_id', 'user_id'],
                'job_applications_job_user_unique'
            );
            $table->index(
                ['user_id', 'status', 'applied_at'],
                'job_applications_user_status_applied_idx'
            );
            $table->index(
                ['job_listing_id', 'status', 'applied_at'],
                'job_applications_job_status_applied_idx'
            );
            $table->index('applied_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
