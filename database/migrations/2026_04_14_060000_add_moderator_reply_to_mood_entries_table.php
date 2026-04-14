<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mood_entries', function (Blueprint $table) {
            $table->text('moderator_reply')->nullable()->after('note');
            $table->foreignId('replied_by_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->timestamp('replied_at')->nullable()->after('replied_by_id');
        });
    }

    public function down(): void
    {
        Schema::table('mood_entries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('replied_by_id');
            $table->dropColumn(['moderator_reply', 'replied_at']);
        });
    }
};
