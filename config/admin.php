<?php

/*
| Staff backend settings.
*/

return [

    // Only these Microsoft accounts can sign in. Comma-separated in ADMIN_ALLOWED_EMAILS.
    'allowed_emails' => array_values(array_filter(array_map(
        fn ($email) => strtolower(trim($email)),
        explode(',', env('ADMIN_ALLOWED_EMAILS', 'r.smith@thesmithcollab.com,brooke.ford@thesmithcollab.com'))
    ))),

    // Elevated staff privileges are separate from sign-in authorization.
    'admin_emails' => array_values(array_filter(array_map(
        fn ($email) => strtolower(trim($email)),
        explode(',', env('ADMIN_ADMIN_EMAILS', 'r.smith@thesmithcollab.com,brooke.ford@thesmithcollab.com'))
    ))),

    // Local-only sign-in without Microsoft, for testing before the Entra app exists.
    // Ignored unless APP_ENV=local. Never turn this on in production.
    'dev_login' => (bool) env('ADMIN_DEV_LOGIN', false),

    // Contact conversations, and the status shown in the inbox for both kinds.
    'statuses' => [
        'new' => 'New',
        'waiting_on_us' => 'Waiting on us',
        'replied' => 'Replied',
        'closed' => 'Closed',
    ],

    // Internship applications move through these stages.
    'stages' => [
        'new' => 'New',
        'reviewing' => 'Reviewing',
        'interview' => 'Interview',
        'offer' => 'Offer',
        'hired' => 'Hired',
        'not_now' => 'Not right now',
    ],

    // People saved from the inbox.
    'person_statuses' => [
        'customer' => ['lead' => 'Lead', 'active_client' => 'Active client', 'past_client' => 'Past client'],
        'intern' => ['applicant' => 'Applicant', 'interviewing' => 'Interviewing', 'current_intern' => 'Current intern', 'alumni' => 'Alumni'],
    ],

    // Reply templates. {first_name} is filled in when a template is picked.
    'templates' => [
        'contact' => [
            'Schedule a call' => "Hi {first_name},\n\nThanks for reaching out to The Smith Collaborative. We'd love to learn more about what you're building. Could you do a 20-minute call this week? Let us know a couple of times that work for you.\n\nThe Smith Collaborative",
            'Pricing overview' => "Hi {first_name},\n\nThanks for your note. Our pricing flexes to fit where you are: sliding-scale hourly rates, a fixed price for a defined project, or community-funded pricing, and you can mix them. Once we understand the scope, we'll recommend the path that fits your budget.\n\nThe Smith Collaborative",
            'Not a fit, with referral' => "Hi {first_name},\n\nThank you for thinking of us. This one isn't a fit for our team right now, but we'd like to point you to someone who can help: [REFERRAL].\n\nWishing you the best,\nThe Smith Collaborative",
        ],
        'internship' => [
            'Invite to interview' => "Hi {first_name},\n\nThanks for applying to our internship program. We'd love to meet you. Please reply with a few times that work for a 30-minute conversation.\n\nThe Smith Collaborative",
            "Thanks, we'll be in touch" => "Hi {first_name},\n\nThanks for your interest in our internship program. We're reviewing applications now and will be in touch soon.\n\nThe Smith Collaborative",
            'Not right now' => "Hi {first_name},\n\nThank you for applying. We don't have a spot that fits right now, but we'll keep your information and reach out if that changes.\n\nThe Smith Collaborative",
        ],
    ],

];
