<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'is_deal_approved')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('is_deal_approved')->default(false)->after('status')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'is_deal_approved')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('is_deal_approved');
            });
        }
    }
};
