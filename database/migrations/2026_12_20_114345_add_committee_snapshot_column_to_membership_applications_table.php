<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('membership_applications', 'committee_snapshot')) {
            Schema::table('membership_applications', function (Blueprint $table) {
                $table->json('committee_snapshot')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Intentionally preserve the committee snapshots and existing records.
    }
};