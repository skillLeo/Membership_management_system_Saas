<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer')->after('email');
            $table->string('status')->default('pending')->after('role');
            $table->foreignId('organisation_id')->nullable()->after('status')->constrained('organisations')->onDelete('cascade');
            $table->foreignId('merchant_id')->nullable()->after('organisation_id')->constrained('merchants')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['organisation_id']);
            $table->dropForeign(['merchant_id']);
            $table->dropColumn(['role', 'status', 'organisation_id', 'merchant_id']);
        });
    }
};