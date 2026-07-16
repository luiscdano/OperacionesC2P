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
        Schema::create('system_audit_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('system_audit_id')->constrained()->cascadeOnDelete();
            $table->string('check_name');
            $table->string('result')->default('observation');
            $table->string('severity')->default('medium');
            $table->text('evidence')->nullable();
            $table->text('corrective_action')->nullable();
            $table->date('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_audit_items');
    }
};
