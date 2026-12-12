<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkms', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->string('subdomain');
            $table->string('owner');
            $table->string('province');
            $table->string('city');
            $table->string('region');
            $table->string('category');
            $table->string('status')->default('Terverifikasi');
            $table->string('mentorship_stage')->default('Digitalisasi Katalog');
            $table->unsignedInteger('mentorship_progress')->default(50);
            $table->unsignedInteger('map_x')->default(50);
            $table->unsignedInteger('map_y')->default(50);
            $table->string('template')->default('natural');
            $table->string('brand_color')->default('#164B32');
            $table->string('tagline');
            $table->text('story');
            $table->string('phone');
            $table->string('banner_image');
            $table->json('testimonials')->nullable();
            $table->json('articles')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('umkm_id');
            $table->string('name');
            $table->string('category');
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('original_price')->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('sold')->default(0);
            $table->decimal('rating', 3, 1)->default(5.0);
            $table->unsignedInteger('reviews_count')->default(1);
            $table->string('badge')->nullable();
            $table->string('image');
            $table->text('description');
            $table->string('region');
            $table->string('status')->default('published');
            $table->timestamps();

            $table->foreign('umkm_id')->references('id')->on('umkms')->cascadeOnDelete();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('buyer_name');
            $table->string('buyer_city');
            $table->string('umkm_id');
            $table->json('items');
            $table->unsignedBigInteger('total');
            $table->string('payment_method');
            $table->string('status')->default('Pesanan Baru');
            $table->string('created_label');
            $table->timestamps();

            $table->foreign('umkm_id')->references('id')->on('umkms')->cascadeOnDelete();
        });

        Schema::create('consultations', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('umkm_id');
            $table->string('mentor_name');
            $table->string('topic');
            $table->string('date_label');
            $table->string('type')->default('Video Call Singkat');
            $table->string('status')->default('Terjadwal');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('umkm_id')->references('id')->on('umkms')->cascadeOnDelete();
        });

        Schema::create('materials', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('title');
            $table->string('category');
            $table->string('duration');
            $table->text('summary');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('umkms');
    }
};
