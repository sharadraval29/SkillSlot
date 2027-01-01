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
        if (Schema::hasTable('provider_requests')) {
            return;
        }

        Schema::create('provider_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('business_name');
            $table->string('owner_name');
            $table->string('email')->index();
            $table->string('phone', 40);
            $table->foreignUuid('service_category_id')->nullable()->constrained('service_categories')->nullOnDelete();
            $table->text('business_details');
            $table->text('address');
            $table->json('documents')->nullable();
            $table->string('status', 32)->default('pending')->index();
            $table->text('review_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('approved_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('provider_profile_id')->nullable()->constrained('provider_profiles')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider_requests');
    }
};
