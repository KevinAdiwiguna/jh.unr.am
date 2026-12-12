<?php

use App\Enums\ContentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('title')->nullable();
            $table->string('department')->nullable();
            $table->string('institution')->nullable();
            $table->string('location')->nullable();
            $table->string('email')->nullable();
            $table->string('office_phone')->nullable();
            $table->string('mobile_phone')->nullable();
            $table->string('fax')->nullable();
            $table->text('office_address')->nullable();
            $table->text('office_address_secondary')->nullable();
            $table->text('bio_short')->nullable();
            $table->text('bio_extended')->nullable();
            $table->longText('bio_full')->nullable();
            $table->text('research_summary')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('cv_version')->nullable();
            $table->date('cv_updated_at')->nullable();
            $table->string('orcid')->nullable();
            $table->string('google_scholar_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('status')->default(ContentStatus::Draft->value)->index();
            $table->string('source')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('degrees', function (Blueprint $table) {
            $table->id();
            $table->string('degree');
            $table->string('field')->nullable();
            $table->string('institution');
            $table->string('location')->nullable();
            $table->unsignedSmallInteger('start_year')->nullable();
            $table->unsignedSmallInteger('end_year')->nullable();
            $table->text('thesis_title')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status')->default(ContentStatus::Draft->value)->index();
            $table->string('source')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('position');
            $table->string('organization');
            $table->string('location')->nullable();
            $table->string('period_label')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false)->index();
            $table->string('type')->index();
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
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('degrees');
        Schema::dropIfExists('profiles');
    }
};
