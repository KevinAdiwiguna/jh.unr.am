<?php

use App\Enums\ContentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_areas', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->json('keywords')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status')->default(ContentStatus::Draft->value)->index();
            $table->string('source')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('normalized_name')->index();
            $table->timestamps();
        });

        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('authors')->nullable();
            $table->string('type')->index();
            $table->unsignedSmallInteger('year')->index();
            $table->string('venue')->nullable();
            $table->string('volume')->nullable();
            $table->string('issue')->nullable();
            $table->string('pages')->nullable();
            $table->string('publisher')->nullable();
            $table->string('doi')->nullable();
            $table->string('url', 2048)->nullable();
            $table->text('abstract')->nullable();
            $table->json('keywords')->nullable();
            $table->longText('citation_apa')->nullable();
            $table->longText('citation_ieee')->nullable();
            $table->longText('citation_bibtex')->nullable();
            $table->foreignId('research_area_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('featured')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status')->default(ContentStatus::Draft->value)->index();
            $table->string('source')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'year']);
            $table->index(['type', 'year']);
        });

        Schema::create('author_publication', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained()->cascadeOnDelete();
            $table->foreignId('publication_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);

            $table->unique(['author_id', 'publication_id']);
            $table->index(['publication_id', 'position']);
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('objectives')->nullable();
            $table->text('outcomes')->nullable();
            $table->string('role')->nullable();
            $table->string('funder')->nullable();
            $table->text('collaborators')->nullable();
            $table->string('period_label')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('project_status')->default('completed')->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status')->default(ContentStatus::Draft->value)->index();
            $table->string('source')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('awards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('organization')->nullable();
            $table->unsignedSmallInteger('year')->nullable()->index();
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status')->default(ContentStatus::Draft->value)->index();
            $table->string('source')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type')->index();
            $table->string('venue')->nullable();
            $table->string('location')->nullable();
            $table->date('activity_date')->nullable()->index();
            $table->string('period_label')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status')->default(ContentStatus::Draft->value)->index();
            $table->string('source')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
        Schema::dropIfExists('awards');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('author_publication');
        Schema::dropIfExists('publications');
        Schema::dropIfExists('authors');
        Schema::dropIfExists('research_areas');
    }
};
