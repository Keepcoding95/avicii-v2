<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dj_profiles', function (Blueprint $table) {
            $table->string('hero_video_path')->nullable()->after('avatar_path');
        });

        if (file_exists(public_path('videos/cinezan1.mp4'))) {
            DB::table('dj_profiles')->update(['hero_video_path' => 'videos/cinezan1.mp4']);
        }
    }

    public function down(): void
    {
        Schema::table('dj_profiles', function (Blueprint $table) {
            $table->dropColumn('hero_video_path');
        });
    }
};
