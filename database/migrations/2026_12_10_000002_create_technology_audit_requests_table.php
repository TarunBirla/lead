<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technology_audit_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 160);
            $table->string('company_name', 160);
            $table->string('website', 255);
            $table->string('industry', 120);
            $table->string('company_size', 60);
            $table->text('main_challenge');
            $table->text('additional_message')->nullable();
            $table->string('status', 40)->default('New')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('submission_hash', 64)->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technology_audit_requests');
    }
};
