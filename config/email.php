<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Brand Identity
    |--------------------------------------------------------------------------
    |
    | Centralized branding for all email templates. These values are used
    | across all email components and Mailables.
    |
    */

    'brand' => [
        'name' => env('APP_NAME', 'TaskFlow'),
        'tagline' => 'Collaborative project management',
        'logo_url' => env('APP_URL', 'http://localhost') . '/favicon.svg',
        'website_url' => env('APP_URL', 'http://localhost'),
        'support_email' => env('MAIL_SUPPORT_EMAIL', env('MAIL_FROM_ADDRESS', 'support@example.com')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Colors
    |--------------------------------------------------------------------------
    |
    | Brand colors used in email templates. These should match your
    | application's design system for consistency.
    |
    */

    'colors' => [
        'primary' => '#00685f',
        'primary_light' => '#9cf2e0',
        'primary_dark' => '#004d44',
        'secondary' => '#4a6360',
        'accent' => '#80d5c0',
        'surface' => '#f8faf6',
        'surface_container' => '#eceee9',
        'surface_container_low' => '#f2f4f0',
        'surface_container_lowest' => '#ffffff',
        'on_surface' => '#191c1b',
        'on_surface_variant' => '#3f4946',
        'outline' => '#6f7976',
        'outline_variant' => '#bfc9c5',
        'success' => '#2e7d32',
        'success_bg' => '#e8f5e9',
        'warning' => '#e65100',
        'warning_bg' => '#fff3e0',
        'error' => '#ba1a1a',
        'error_bg' => '#ffdad6',
        'info' => '#1565c0',
        'info_bg' => '#e3f2fd',
    ],

    /*
    |--------------------------------------------------------------------------
    | Typography
    |--------------------------------------------------------------------------
    |
    | Font stack and sizing for email templates.
    |
    */

    'font' => [
        'family' => "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif",
        'size_body' => '15px',
        'size_small' => '13px',
        'size_heading' => '20px',
        'size_title' => '24px',
        'line_height' => '1.6',
    ],

    /*
    |--------------------------------------------------------------------------
    | Footer
    |--------------------------------------------------------------------------
    |
    | Footer configuration for all emails.
    |
    */

    'footer' => [
        'copyright' => '&copy; ' . date('Y') . ' ' . env('APP_NAME', 'TaskFlow') . '. All rights reserved.',
        'unsubscribe_text' => 'You received this email because you have an account with us.',
        'show_social' => true,
        'social' => [
            'twitter' => env('SOCIAL_TWITTER_URL', ''),
            'github' => env('SOCIAL_GITHUB_URL', ''),
            'linkedin' => env('SOCIAL_LINKEDIN_URL', ''),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Defaults
    |--------------------------------------------------------------------------
    |
    | Default values for email components.
    |
    */

    'defaults' => [
        'greeting' => 'Hello',
        'signature' => 'The ' . env('APP_NAME', 'TaskFlow') . ' Team',
        'button_text' => 'Get Started',
        'max_width' => '600px',
    ],

];
