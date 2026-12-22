<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
        });

        foreach ([
            'whatsapp_url' => 'https://wa.me/573168541909',
            'phone_display' => '(57 1) 4761288',
            'phone_tel' => '+5714761288',
            'facebook_url' => '',
            'instagram_url' => '',
            'youtube_url' => '',
        ] as $key => $value) {
            DB::table('site_settings')->insert(['key' => $key, 'value' => $value]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};