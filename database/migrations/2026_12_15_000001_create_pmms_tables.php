<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->text('description')->nullable();
            $table->string('location'); $table->string('client')->nullable(); $table->string('category')->index();
            $table->string('manager')->nullable(); $table->decimal('budget', 14, 2)->nullable();
            $table->date('start_date'); $table->date('target_completion_date'); $table->date('actual_completion_date')->nullable();
            $table->enum('status', ['pending','upcoming','active','completed'])->default('pending')->index();
            $table->enum('progress_mode', ['automatic','manual'])->default('automatic');
            $table->decimal('actual_progress', 5, 2)->default(0); $table->decimal('expected_progress', 5, 2)->default(0);
            $table->decimal('daily_increment', 5, 2)->default(0); $table->boolean('increment_paused')->default(false);
            $table->date('last_increment_date')->nullable(); $table->timestamp('last_progress_update')->nullable();
            $table->timestamps(); $table->index(['status','start_date','target_completion_date']);
        });
        Schema::create('project_assignments', function (Blueprint $table) {
            $table->id(); $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('assignment_role')->default('engineer');
            $table->timestamps(); $table->unique(['project_id','user_id']);
        });
        Schema::create('project_progress', function (Blueprint $table) {
            $table->id(); $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->decimal('actual_progress',5,2);
            $table->decimal('expected_progress',5,2); $table->string('mode'); $table->decimal('increment_applied',5,2)->default(0);
            $table->text('remarks')->nullable(); $table->timestamps(); $table->index(['project_id','created_at']);
        });
        Schema::create('project_progress_settings', function (Blueprint $table) {
            $table->id(); $table->foreignId('project_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('at_risk_threshold',5,2)->default(10); $table->decimal('critical_threshold',5,2)->default(25);
            $table->boolean('increment_paused')->default(false); $table->timestamps();
        });
        Schema::create('project_status_histories', function (Blueprint $table) {
            $table->id(); $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->string('status'); $table->text('reason')->nullable(); $table->timestamps();
        });
        Schema::create('project_activities', function (Blueprint $table) {
            $table->id(); $table->foreignId('project_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action'); $table->text('description'); $table->timestamps(); $table->index(['project_id','created_at']);
        });
        Schema::create('notifications', function (Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->foreignId('project_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('type'); $table->string('title'); $table->text('message'); $table->timestamp('read_at')->nullable(); $table->string('dedupe_key')->nullable()->index(); $table->timestamps();
        });
        Schema::create('project_attachments', function (Blueprint $table) {
            $table->id(); $table->foreignId('project_id')->constrained()->cascadeOnDelete(); $table->foreignId('user_id')->constrained();
            $table->string('type'); $table->string('original_name'); $table->string('path'); $table->string('mime_type'); $table->unsignedBigInteger('size');
            $table->boolean('approved')->default(false)->index(); $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete(); $table->timestamp('approved_at')->nullable(); $table->timestamps();
        });
        Schema::create('project_completion_records', function (Blueprint $table) {
            $table->id(); $table->foreignId('project_id')->unique()->constrained()->cascadeOnDelete(); $table->foreignId('confirmed_by')->constrained('users'); $table->date('completion_date'); $table->text('remarks')->nullable(); $table->timestamps();
        });
    }
    public function down(): void { foreach (['project_completion_records','project_attachments','notifications','project_activities','project_status_histories','project_progress_settings','project_progress','project_assignments','projects'] as $table) Schema::dropIfExists($table); }
};
