<?php

use App\Enums\ContentStatus;
use App\Enums\SupervisionAvailability;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->index();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('level')->index();
            $table->string('semester')->nullable();
            $table->text('description')->nullable();
            $table->json('objectives')->nullable();
            $table->string('language')->nullable();
            $table->string('syllabus_path')->nullable();
            $table->string('materials_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status')->default(ContentStatus::Draft->value)->index();
            $table->string('source')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('supervisions', function (Blueprint $table) {
            $table->id();
            $table->string('level')->index();
            $table->unsignedInteger('capacity')->nullable();
            $table->unsignedInteger('current_count')->nullable();
            $table->string('availability')->default(SupervisionAvailability::ContactForInquiry->value)->index();
            $table->json('topics')->nullable();
            $table->text('eligibility')->nullable();
            $table->text('application_instructions')->nullable();
            $table->string('application_period')->nullable();
            $table->string('contact_email')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status')->default(ContentStatus::Draft->value)->index();
            $table->string('source')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('authors')->nullable();
            $table->string('publisher')->nullable();
            $table->unsignedSmallInteger('year')->nullable()->index();
            $table->string('isbn')->nullable();
            $table->string('cover_path')->nullable();
            $table->text('description')->nullable();
            $table->string('url', 2048)->nullable();
            $table->string('book_type')->default('book')->index();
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
        Schema::dropIfExists('books');
        Schema::dropIfExists('supervisions');
        Schema::dropIfExists('courses');
    }
};
