<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('buyer')->after('email');
            $table->string('role_label')->default('Buyer')->after('role');
            $table->string('title')->nullable()->after('role_label');
            $table->string('avatar', 5)->default('US')->after('title');
            $table->string('umkm_id')->nullable()->after('avatar');
            $table->string('region')->nullable()->after('umkm_id');
            $table->boolean('elderly_mode')->default(false)->after('region');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'role_label', 'title', 'avatar', 'umkm_id', 'region', 'elderly_mode']);
        });
    }
};
