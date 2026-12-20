<?php

namespace Database\Seeders;

use App\Models\InternInterest;
use App\Models\Person;
use App\Services\InboxRecorder;
use Illuminate\Database\Seeder;

/**
 * Adds one sample intern for checking the staff backend on a Mac:
 * an application in the inbox, and a saved intern in People with the Email button.
 *
 *   php artisan db:seed --class=SampleInternSeeder
 *
 * Set SAMPLE_INTERN_EMAIL in .env to send to an inbox you can check (once Microsoft Graph is set up).
 * Never runs in production.
 */
class SampleInternSeeder extends Seeder
{
    public function run(InboxRecorder $inbox): void
    {
        if (app()->environment('production')) {
            $this->command?->error('The sample intern is for local testing only. Nothing was added.');

            return;
        }

        $email = strtolower(env('SAMPLE_INTERN_EMAIL', 'maya.chen.sample@example.com'));

        if (Person::where('email', $email)->exists()) {
            $this->command?->warn("A sample intern with {$email} already exists. Nothing was added.");

            return;
        }

        $application = InternInterest::create([
            'name' => 'Maya Chen (sample)',
            'email' => $email,
            'school' => 'Virginia Commonwealth University',
            'link' => 'https://example.com/maya-portfolio',
            'areas' => ['Design', 'Development'],
            'availability' => 'Spring semester, about 15 hours a week',
            'about' => "I'm a junior studying graphic design and teaching myself front-end code. I'd love to work on real client projects and learn how a studio runs.\n\n(This is a sample application for testing the staff backend.)",
        ]);

        $conversation = $inbox->internship($application);
        $conversation->update(['stage' => 'reviewing']);
        $conversation->person->saveAs('intern', 'applicant');

        $this->command?->info("Added Maya Chen (sample) <{$email}>. Find her under People, then choose Email.");
    }
}
