<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_audits', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('area');
            $table->string('severity')->default('medium');
            $table->string('status')->default('open');
            $table->string('audited_by')->nullable();
            $table->date('audited_at')->nullable();
            $table->date('due_date')->nullable();
            $table->text('summary')->nullable();
            $table->text('recommendations')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_audits');
    }
};
