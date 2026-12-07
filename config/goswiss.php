<?php

/*
|--------------------------------------------------------------------------
| Go Swiss Tours: brand-level configuration
|--------------------------------------------------------------------------
| Anything an editor should change lives in the `settings` table (Admin >
| Site settings). The values below are the defaults used until it is set.
| Values written as [CONFIRM: ...] are placeholders listed in
| docs/reference/CONTENT_TO_CONFIRM.md. Never invent business facts here.
*/

return [

    // Bump when the consent wording or Terms/Privacy change materially.
    'terms_version' => '2026-12-draft-1',

    // Stored with every enquiry as evidence. {company} is replaced by the
    // legal company name. DO NOT edit the wording without legal sign-off.
    'consent_text' => 'I agree to the Terms and Conditions and Privacy Policy provided by {company}. '
        .'By providing my phone number, I consent to receive SMS messages from {company} regarding my enquiry, '
        .'booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. '
        .'Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.',

    // First-touch tracking cookie lifetime in days.
    'tracking_days' => 30,
    'tracking_keys' => ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid', 'utm_device', 'utm_adcreative', 'utm_adposition'],

    // Enquiries allowed per IP per minute / per hour.
    'rate_limit_per_minute' => 3,
    'rate_limit_per_hour' => 10,

    'form_names' => [
        'hero_quiz' => 'Hero quiz',
        'header_modal' => 'Header modal',
        'package_quote' => 'Package quote',
        'package_question' => 'Ask a question',
        'contact' => 'Contact page',
    ],

    'statuses' => ['new' => 'New', 'contacted' => 'Contacted', 'quoted' => 'Quoted', 'won' => 'Won', 'lost' => 'Lost'],

    // Default site settings (override in admin).
    'defaults' => [
        'brand_name' => 'Go Swiss Tours',
        'company_name' => 'Go Swiss Tours',   // [CONFIRM: legal company name] (Admin > Site settings)
        'tagline' => 'Explore Switzerland Your Way',
        'phone' => '+18662177324',          // from goswisstours.com
        'phone_display' => '+1 866-217-7324',
        'email' => 'info@goswisstours.com',
        'address' => 'Kilroys House, Patrick Street, Mullingar, Co. Westmeath, N91 N6CW',
        'facebook_url' => '',
        'instagram_url' => '',
        'youtube_url' => '',
        'notification_emails' => '',
        'gtm_id' => '',
        'google_rating_enabled' => '1',   // rating goswisstours.com shows (Excellent, 182+ Reviews on Google; 2026-12-07): [CONFIRM] keep it current
        'google_rating' => '4.9',
        'google_reviews_count' => '182',
        'google_reviews_url' => '',
        'recaptcha_site_key' => '',
        'recaptcha_secret_key' => '',
        'modal_discount_percent' => '',
        'footer_text' => 'Explore Switzerland your way: private, guided or tailor-made. Choose a self-drive, chauffeur-driven, coach or rail tour of Switzerland. Get a free, no-obligation quote.',
        'default_meta_title' => 'Go Swiss Tours | Self Drive, Chauffeur, Coach and Rail Tours of Switzerland',
        'default_meta_description' => 'Self drive, chauffeur driven, coach and rail tours of Switzerland. Alpine peaks, lakes and storybook towns, planned for you. Get a free quote.',
        'default_og_image' => '',
        'logo' => '',
        'favicon' => '',
    ],
];
