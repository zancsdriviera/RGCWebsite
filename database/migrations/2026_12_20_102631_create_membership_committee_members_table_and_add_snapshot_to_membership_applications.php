
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_committee_members', function (Blueprint $table) {
            $table->id();
            $table->string('position');
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('sort_order');
        });

        Schema::table('membership_applications', function (Blueprint $table) {
            $table->json('membership_committee_snapshot')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('membership_applications', function (Blueprint $table) {
            $table->dropColumn('membership_committee_snapshot');
        });

        Schema::dropIfExists('membership_committee_members');
    }
};
