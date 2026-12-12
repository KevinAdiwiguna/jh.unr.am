<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identity
    |--------------------------------------------------------------------------
    |
    | Defaults used for meta tags and the fallback hero when the CMS has no
    | published profile yet. Runtime values come from the `profiles` table.
    |
    */
    'name' => 'Dr. JunSeok Ioseph Hwang',
    'short_name' => 'JunSeok Hwang',
    'title' => 'Professor of Technology Management, Economics, and Policy',
    'department' => 'Technology Management, Economics, and Policy Program (TEMEP)',
    'institution' => 'Seoul National University',
    'location' => 'Seoul, Republic of Korea',
    'email' => 'junhwang@snu.ac.kr',
    'fallback_name' => 'Dr. JunSeok Ioseph Hwang',

    'description' => 'Professor at Seoul National University working on technological innovation, science and technology policy, and the economics of information and communications technology.',

    'cv' => [
        'path' => 'documents/cv-junseok-hwang-2025-03-30.pdf',
        'label' => 'Curriculum Vitae — English edition',
        'version' => 'March 2025',
        'updated' => '2025-03-30',
    ],

    'navigation' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Research', 'route' => 'research.index'],
        ['label' => 'Publications', 'route' => 'publications.index'],
        ['label' => 'Projects', 'route' => 'projects.index'],
        ['label' => 'Gallery', 'route' => 'gallery.index'],
        ['label' => 'Teaching', 'route' => 'teaching.index'],
        ['label' => 'Contact', 'route' => 'contact.index'],
    ],

    'social' => [
        'google_scholar' => null,
        'orcid' => null,
        'linkedin' => null,
    ],

    'publication_per_page' => 25,

    'admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@junseokhwang.test'),
        'password' => env('ADMIN_PASSWORD', 'change-this-password'),
    ],

    'research_areas' => [
        'technological-innovation' => 'Technological innovation',
        'emerging-technology' => 'Emerging technology',
        'science-and-technology-policy' => 'Science and technology policy',
        'ict-policy' => 'Information and communications technology policy',
        'network-economics' => 'Network economics',
        'spectrum-policy' => 'Spectrum allocation policy',
    ],
];
