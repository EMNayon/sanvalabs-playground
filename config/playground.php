<?php

return [

    'github' => 'https://github.com/EMNayon',

    'packagist' => 'https://packagist.org/packages/sanvalabs/',

    /*
    |--------------------------------------------------------------------------
    | Packages
    |--------------------------------------------------------------------------
    |
    | The header menu and the footer are built from this list. To add a new
    | package, add one entry here.
    |
    | name:    the repository and Composer package name (sanvalabs/{name})
    | title:   shown in the menu
    | summary: one short line under the title in the menu
    | path:    the demo page; it and everything under it mark the menu item active
    |
    */

    'packages' => [
        [
            'name' => 'bangla-converter',
            'title' => 'Bangla Converter',
            'summary' => 'Numbers and dates in Bangla',
            'path' => 'bangla',
        ],
        [
            'name' => 'bd-phone-validator',
            'title' => 'Phone Validator',
            'summary' => 'Validate BD mobile numbers',
            'path' => 'phone',
        ],
        [
            'name' => 'eloquent-slug',
            'title' => 'Eloquent Slug',
            'summary' => 'Unique slugs for models',
            'path' => 'slug',
        ],
        [
            'name' => 'api-response',
            'title' => 'API Response',
            'summary' => 'One JSON format for APIs',
            'path' => 'api-demo',
        ],
        [
            'name' => 'bd-locations',
            'title' => 'BD Locations',
            'summary' => 'Divisions, districts, upazilas',
            'path' => 'locations',
        ],
        [
            'name' => 'eloquent-image',
            'title' => 'Eloquent Image',
            'summary' => 'Image uploads for models',
            'path' => 'image',
        ],
    ],

];
