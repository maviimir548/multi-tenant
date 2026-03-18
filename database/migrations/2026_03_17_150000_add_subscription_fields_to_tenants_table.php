<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (! Schema::hasColumn('tenants', 'plan')) {
                $table->string('plan')->default('free')->after('data');
            }

            if (! Schema::hasColumn('tenants', 'subscription_status')) {
                $table->string('subscription_status')->default('active')->after('plan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            if (Schema::hasColumn('tenants', 'subscription_status')) {
                $table->dropColumn('subscription_status');
            }

            if (Schema::hasColumn('tenants', 'plan')) {
                $table->dropColumn('plan');
            }
        });
    }
};
