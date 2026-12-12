<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            $table->string('verification_status')->default('verified')->after('status');
            $table->string('store_photo')->nullable()->after('banner_image');
            $table->decimal('latitude', 10, 6)->nullable()->after('map_y');
            $table->decimal('longitude', 10, 6)->nullable()->after('latitude');
            $table->json('custom_form_answers')->nullable()->after('articles');
        });

        Schema::create('verification_form_fields', function (Blueprint $table) {
            $table->id();
            $table->string('field_key')->unique();
            $table->string('label');
            $table->string('type')->default('text'); // text, textarea, select
            $table->string('placeholder')->nullable();
            $table->json('options')->nullable();
            $table->boolean('required')->default(true);
            $table->unsignedInteger('sort_order')->default(1);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_form_fields');
        Schema::table('umkms', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['verification_status', 'store_photo', 'latitude', 'longitude', 'custom_form_answers']);
        });
    }
};
