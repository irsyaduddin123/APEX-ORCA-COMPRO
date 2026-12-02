<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            //
            $table->string('about_page_label')->nullable();
            $table->text('about_page_paragraph2')->nullable();
            $table->text('about_page_paragraph3')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            //
            $table->dropColumn([
                'about_page_label',
                'about_page_paragraph2',
                'about_page_paragraph3',
            ]);
        });
    }
};
