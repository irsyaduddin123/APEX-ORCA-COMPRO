<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'tagline',
        'logo',

        // Home - Hero
        'hero_label',
        'hero_description',
        'hero_image',

        // Home - About
        'about_heading',
        'about',
        'about_second',
        'about_image',

        // About Page
        'about_page_heading',
        'about_page_description',
        'vision',
        'mission',

        // Contact
        'contact_heading',
        'contact_description',
        'email',
        'phone',
        'address',

        // Home - Contact
        'home_contact_heading',
        'home_contact_description',

        'about_page_label',
        'about_page_paragraph2',
        'about_page_paragraph3',
    ];
}