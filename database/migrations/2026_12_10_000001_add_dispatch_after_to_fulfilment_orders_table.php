<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fulfilment_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('fulfilment_orders', 'dispatch_after')) {
                $table->timestamp('dispatch_after')->nullable()->after('ready_at')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('fulfilment_orders', function (Blueprint $table) {
            if (Schema::hasColumn('fulfilment_orders', 'dispatch_after')) {
                $table->dropIndex(['dispatch_after']);
                $table->dropColumn('dispatch_after');
            }
        });
    }
};
