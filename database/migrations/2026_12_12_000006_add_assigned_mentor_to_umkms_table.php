<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->string('assigned_mentor_email')->nullable()->after('verification_status');
            $table->string('assigned_mentor_name')->nullable()->after('assigned_mentor_email');
        });
    }

    public function down(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->dropColumn(['assigned_mentor_email', 'assigned_mentor_name']);
        });
    }
};
