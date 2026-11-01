<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('ivr_campaigns')) {
            Schema::create('ivr_campaigns', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('caller_id')->constrained('callers')->cascadeOnDelete();
                $table->foreignId('audio_id')->nullable()->constrained('audio')->nullOnDelete();
                $table->foreignId('group_id')->nullable()->constrained('groups')->nullOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('type')->default('order_confirm'); // order_confirm, survey, custom
                $table->string('audio_mode')->default('upload'); // upload, prompt
                $table->text('prompt_text')->nullable();
                $table->json('key_actions')->nullable();
                $table->string('webhook_url')->nullable();
                $table->string('webhook_secret')->nullable();
                $table->unsignedInteger('timeout_seconds')->default(8);
                $table->string('status')->default('pending');
                $table->unsignedInteger('total_calls')->default(0);
                $table->unsignedInteger('completed_calls')->default(0);
                $table->timestamp('scheduled_at')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('calls', function (Blueprint $table) {
            if (! Schema::hasColumn('calls', 'ivr_campaign_id')) {
                $table->foreignId('ivr_campaign_id')->nullable()->after('campaign_id')->constrained('ivr_campaigns')->nullOnDelete();
            }
            if (! Schema::hasColumn('calls', 'dtmf_digit')) {
                $table->string('dtmf_digit', 16)->nullable()->after('content');
            }
            if (! Schema::hasColumn('calls', 'dtmf_label')) {
                $table->string('dtmf_label')->nullable()->after('dtmf_digit');
            }
            if (! Schema::hasColumn('calls', 'webhook_sent_at')) {
                $table->timestamp('webhook_sent_at')->nullable()->after('dtmf_label');
            }
            if (! Schema::hasColumn('calls', 'webhook_response_code')) {
                $table->unsignedSmallInteger('webhook_response_code')->nullable()->after('webhook_sent_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('calls', function (Blueprint $table) {
            if (Schema::hasColumn('calls', 'ivr_campaign_id')) {
                $table->dropForeign(['ivr_campaign_id']);
                $table->dropColumn('ivr_campaign_id');
            }
            $table->dropColumn([
                'dtmf_digit',
                'dtmf_label',
                'webhook_sent_at',
                'webhook_response_code',
            ]);
        });

        Schema::dropIfExists('ivr_campaigns');
    }
};
