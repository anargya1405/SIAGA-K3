<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            if (!Schema::hasColumn('assets', 'expiry_date')) {
                $table->date('expiry_date')->nullable()->after('due_date');
            }
            if (!Schema::hasColumn('assets', 'media_type')) {
                $table->string('media_type')->nullable()->after('type');
            }
        });

        Schema::table('records', function (Blueprint $table) {
            if (!Schema::hasColumn('records', 'followup_note')) {
                $table->text('followup_note')->nullable()->after('resolution');
            }
            if (!Schema::hasColumn('records', 'followup_attachment')) {
                $table->string('followup_attachment')->nullable()->after('followup_note');
            }
            if (!Schema::hasColumn('records', 'doc_code')) {
                $table->string('doc_code')->nullable()->after('title');
            }
        });

        if (!Schema::hasTable('notification_reads')) {
            Schema::create('notification_reads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('notif_key');
                $table->timestamp('created_at')->nullable();
                $table->unique(['user_id', 'notif_key']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_reads');
        Schema::table('records', function (Blueprint $table) {
            $table->dropColumn(['followup_note', 'followup_attachment', 'doc_code']);
        });
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['expiry_date', 'media_type']);
        });
    }
};
