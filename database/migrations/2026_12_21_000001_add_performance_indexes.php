<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->index('created_at', 'items_created_at_index');
            $table->index(['owner_id', 'state'], 'items_owner_state_index');
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->index('request_date', 'requests_request_date_index');
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->index(['return_status', 'return_reported_at'], 'rentals_return_status_reported_index');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex('items_created_at_index');
            $table->dropIndex('items_owner_state_index');
        });

        Schema::table('requests', function (Blueprint $table) {
            $table->dropIndex('requests_request_date_index');
        });

        Schema::table('rentals', function (Blueprint $table) {
            $table->dropIndex('rentals_return_status_reported_index');
        });
    }
};
