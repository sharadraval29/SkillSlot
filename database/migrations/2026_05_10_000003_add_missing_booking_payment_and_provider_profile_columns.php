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
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (!Schema::hasColumn('bookings', 'cancelled_by')) {
                    $table->string('cancelled_by', 32)->nullable()->after('cancelled_at')->index();
                }

                if (!Schema::hasColumn('bookings', 'cancellation_reason')) {
                    $table->text('cancellation_reason')->nullable()->after('cancelled_by');
                }
            });
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'cancellation_fee_amount')) {
                    $table->decimal('cancellation_fee_amount', 12, 2)->default(0)->after('refunded_amount');
                }
            });
        }

        if (Schema::hasTable('provider_profiles')) {
            Schema::table('provider_profiles', function (Blueprint $table) {
                if (!Schema::hasColumn('provider_profiles', 'availability_status')) {
                    $table->string('availability_status', 32)->default('available')->after('status')->index();
                }

                if (!Schema::hasColumn('provider_profiles', 'unavailable_from')) {
                    $table->timestamp('unavailable_from')->nullable()->after('availability_status');
                }

                if (!Schema::hasColumn('provider_profiles', 'unavailable_until')) {
                    $table->timestamp('unavailable_until')->nullable()->after('unavailable_from');
                }

                if (!Schema::hasColumn('provider_profiles', 'unavailability_reason')) {
                    $table->string('unavailability_reason')->nullable()->after('unavailable_until');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                $columns = array_values(array_filter(
                    ['cancelled_by', 'cancellation_reason'],
                    fn (string $column): bool => Schema::hasColumn('bookings', $column)
                ));

                if ($columns !== []) {
                    $table->dropColumn($columns);
                }
            });
        }

        if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'cancellation_fee_amount')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('cancellation_fee_amount');
            });
        }

        if (Schema::hasTable('provider_profiles')) {
            Schema::table('provider_profiles', function (Blueprint $table) {
                $columns = array_values(array_filter(
                    ['availability_status', 'unavailable_from', 'unavailable_until', 'unavailability_reason'],
                    fn (string $column): bool => Schema::hasColumn('provider_profiles', $column)
                ));

                if ($columns !== []) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
