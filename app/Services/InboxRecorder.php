<?php

namespace App\Services;

use App\Models\ContactSubmission;
use App\Models\Conversation;
use App\Models\InternInterest;
use App\Models\Person;

/**
 * Turns a website form submission into a person, a conversation and its first message,
 * so it shows up in the staff inbox.
 */
class InboxRecorder
{
    public function contact(ContactSubmission $submission): Conversation
    {
        $person = $this->person($submission->name, $submission->email, $submission->organization, 'contact_form', $submission->program_id ?? 1);

        return $this->open($person, $submission, 'contact', 'Your message to The Smith Collaborative', $submission->message);
    }

    public function internship(InternInterest $interest): Conversation
    {
        $person = $this->person($interest->name, $interest->email, $interest->school, 'internship_form', $interest->program_id ?? 1);

        return $this->open($person, $interest, 'internship', 'Your internship application', $interest->about, 'new');
    }

    private function person(string $name, string $email, ?string $organization, string $source, int $programId): Person
    {
        $person = Person::firstOrCreate(['program_id' => $programId, 'email' => strtolower(trim($email))], ['name' => $name, 'organization' => $organization, 'source' => $source]);
        $person->name = $name;
        $person->organization = $organization ?: $person->organization;
        $person->source ??= $source;
        $person->save();

        return $person;
    }

    private function open(Person $person, $submission, string $type, string $subject, string $body, ?string $stage = null): Conversation
    {
        $conversation = new Conversation([
            'person_id' => $person->id,
            'program_id' => $person->program_id ?? 1,
            'type' => $type,
            'status' => 'new',
            'stage' => $stage,
            'subject' => $subject,
            'last_message_at' => now(),
        ]);
        $conversation->submission()->associate($submission);
        $conversation->save();

        $conversation->messages()->create([
            'direction' => 'in',
            'channel' => 'form',
            'from_name' => $person->name,
            'from_email' => $person->email,
            'body' => $body,
            'sent_at' => now(),
        ]);

        return $conversation;
    }
}
