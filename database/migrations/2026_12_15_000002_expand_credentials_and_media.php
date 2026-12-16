<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (DB::getDriverName() === 'mysql') DB::statement("ALTER TABLE users MODIFY role ENUM('admin','engineer','staff','user') NOT NULL DEFAULT 'user'");
        Schema::table('project_attachments', function (Blueprint $table) {
            if (!Schema::hasColumn('project_attachments','approved')) $table->boolean('approved')->default(false)->index();
            if (!Schema::hasColumn('project_attachments','approved_by')) $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            if (!Schema::hasColumn('project_attachments','approved_at')) $table->timestamp('approved_at')->nullable();
        });
    }
    public function down(): void { if (DB::getDriverName() === 'mysql') DB::statement("ALTER TABLE users MODIFY role ENUM('admin','engineer') NOT NULL DEFAULT 'engineer'"); }
};
