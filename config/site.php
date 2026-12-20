<?php

/*
| Site-wide details used by the layout, footer, forms and emails.
| Change a value here and it updates everywhere it appears.
*/

return [

    'name' => 'The Smith Collaborative',
    'legal_name' => 'Smith Collaborative LLC',

    // Where form submissions are emailed.
    'inbox' => env('SITE_INBOX', 'hello@thesmithcollab.com'),

    'emails' => [
        'hello' => 'hello@thesmithcollab.com',
        'privacy' => 'privacy@thesmithcollab.com',
        'accessibility' => 'accessibility@thesmithcollab.com',
    ],

    'phone' => '804-413-9193',
    'phone_href' => '+18044139193',
    'address' => ['2211 Dicken Rd, Suite 300H', 'Richmond, VA 23230'],
    'hours' => 'Monday to Friday, 9 AM to 5 PM',

    'social' => [
        'LinkedIn' => 'https://www.linkedin.com/company/thesmithcollab',
        'Facebook' => 'https://www.facebook.com/thesmithcollab',
        'Threads' => 'https://www.threads.net/@thesmithcollab',
        'Instagram' => 'https://www.instagram.com/thesmithcollab',
    ],

    // Choices offered on the contact form.
    'contact' => [
        'stages' => ['Just an idea', 'Early-stage startup', 'Established business', 'Nonprofit or community group', 'Something else'],
        'budgets' => ['Zero budget for now', 'Under $5,000', '$5,000 to $25,000', 'Over $25,000', 'Not sure yet'],
    ],

    // Choices offered on the internship interest form.
    'internship' => [
        'areas' => ['Brand & creative', 'Data, dashboards & apps', 'Real estate & construction', 'Consulting & operations', 'STEAM education', 'Starting my own business'],
        'availability' => ['During the school year', 'Summer', 'Year-round', 'Not sure yet'],
    ],

];
