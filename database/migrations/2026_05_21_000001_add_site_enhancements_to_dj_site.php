<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dj_profiles', function (Blueprint $table) {
            $table->string('credibility_line')->nullable()->after('bio');
            $table->string('press_kit_url')->nullable()->after('credibility_line');
            $table->string('booking_availability_text')->nullable()->after('booking_message_template');
        });

        Schema::table('tracks', function (Blueprint $table) {
            $table->string('subtitle')->nullable()->after('title');
        });
    }

    public function down(): void
    {
        Schema::table('dj_profiles', function (Blueprint $table) {
            $table->dropColumn(['credibility_line', 'press_kit_url', 'booking_availability_text']);
        });

        Schema::table('tracks', function (Blueprint $table) {
            $table->dropColumn('subtitle');
        });
    }
};
