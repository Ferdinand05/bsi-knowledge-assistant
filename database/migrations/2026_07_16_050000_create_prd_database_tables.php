<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 50)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        DB::table('roles')->insert([
            ['name' => 'Administrator', 'slug' => 'admin', 'description' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'User', 'slug' => 'user', 'description' => null, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->string('user_type', 30)->nullable()->after('password')->index();
            $table->string('status', 20)->default('active')->after('user_type')->index();
            $table->timestamp('last_login_at')->nullable()->after('status')->index();
            $table->softDeletes();

            $table->index('role_id');
        });

        Schema::create('knowledge_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 160)->unique();
            $table->text('description')->nullable();
            $table->string('icon', 100)->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('knowledge_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_category_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('source_type', 30)->index();
            $table->text('description')->nullable();
            $table->text('official_url')->nullable();
            $table->boolean('is_official')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index('knowledge_category_id');
        });

        Schema::create('knowledge_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_source_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('disk', 50)->default('r2');
            $table->string('bucket', 100)->nullable();
            $table->text('object_key')->unique();
            $table->string('original_filename');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size');
            $table->string('checksum', 64)->index();
            $table->string('version', 50)->nullable();
            $table->date('effective_at')->nullable()->index();
            $table->date('expires_at')->nullable()->index();
            $table->string('status', 30)->default('draft')->index();
            $table->text('processing_error')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['knowledge_source_id', 'slug']);
            $table->index('knowledge_source_id');
            $table->index('uploaded_by');
        });

        Schema::create('document_chunks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_document_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('chunk_index');
            $table->text('content');
            $table->string('content_hash', 64)->index();
            $table->unsignedInteger('token_count')->nullable();
            $table->unsignedInteger('page_number')->nullable()->index();
            $table->string('section_title')->nullable();
            $table->string('heading')->nullable();
            $table->string('embedding_provider', 50)->nullable();
            $table->string('embedding_model', 150)->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->unique(['knowledge_document_id', 'chunk_index']);
            $table->index('knowledge_document_id');
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('knowledge_category_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->text('question');
            $table->text('answer');
            $table->jsonb('keywords')->nullable();
            $table->text('source_url')->nullable();
            $table->integer('priority')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index('knowledge_category_id');
            $table->index('created_by');
        });

        Schema::create('message_sources', function (Blueprint $table) {
            $table->id();
            $table->string('agent_conversation_message_id', 36);
            $table->foreignId('document_chunk_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('retrieval_rank')->index();
            $table->decimal('similarity_score', 10, 8)->nullable();
            $table->decimal('rerank_score', 10, 8)->nullable();
            $table->text('excerpt')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->timestamps();

            $table->foreign('agent_conversation_message_id')->references('id')->on(config('ai.conversations.tables.messages', 'agent_conversation_messages'));
            $table->unique(['agent_conversation_message_id', 'document_chunk_id']);
            $table->index('agent_conversation_message_id');
            $table->index('document_chunk_id');
        });

        Schema::create('message_feedback', function (Blueprint $table) {
            $table->id();
            $table->string('agent_conversation_message_id', 36);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('rating', 20)->index();
            $table->string('reason', 50)->nullable()->index();
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->foreign('agent_conversation_message_id')->references('id')->on(config('ai.conversations.tables.messages', 'agent_conversation_messages'));
            $table->unique(['user_id', 'agent_conversation_message_id']);
            $table->index('agent_conversation_message_id');
            $table->index('user_id');
        });

        Schema::create('unanswered_questions', function (Blueprint $table) {
            $table->id();
            $table->string('agent_conversation_message_id', 36)->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->text('question');
            $table->text('normalized_question')->nullable();
            $table->string('reason', 50)->index();
            $table->decimal('highest_similarity_score', 10, 8)->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->text('resolution_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->foreign('agent_conversation_message_id')->references('id')->on(config('ai.conversations.tables.messages', 'agent_conversation_messages'));
            $table->index('agent_conversation_message_id');
            $table->index('user_id');
            $table->index('assigned_to');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unanswered_questions');
        Schema::dropIfExists('message_feedback');
        Schema::dropIfExists('message_sources');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('document_chunks');
        Schema::dropIfExists('knowledge_documents');
        Schema::dropIfExists('knowledge_sources');
        Schema::dropIfExists('knowledge_categories');

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropIndex(['role_id']);
            $table->dropIndex(['user_type']);
            $table->dropIndex(['status']);
            $table->dropIndex(['last_login_at']);
            $table->dropColumn(['role_id', 'user_type', 'status', 'last_login_at', 'deleted_at']);
        });

        Schema::dropIfExists('roles');
    }
};
