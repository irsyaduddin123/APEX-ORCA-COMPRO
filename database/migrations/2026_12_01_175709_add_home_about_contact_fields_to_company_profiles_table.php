
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            // Identitas perusahaan
            $table->string('logo')->nullable();

            // Home - Hero
            $table->string('hero_label')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_image')->nullable();

            // Home - About Preview
            $table->string('about_heading')->nullable();
            $table->text('about_second')->nullable();
            $table->string('about_image')->nullable();

            // About Page
            $table->string('about_page_heading')->nullable();
            $table->text('about_page_description')->nullable();
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();

            // Contact
            $table->string('contact_heading')->nullable();
            $table->text('contact_description')->nullable();

            // Home - Contact Preview
            $table->string('home_contact_heading')->nullable();
            $table->text('home_contact_description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'logo',
                'hero_label',
                'hero_description',
                'hero_image',
                'about_heading',
                'about_second',
                'about_image',
                'about_page_heading',
                'about_page_description',
                'vision',
                'mission',
                'contact_heading',
                'contact_description',
                'home_contact_heading',
                'home_contact_description',
            ]);
        });
    }
};
