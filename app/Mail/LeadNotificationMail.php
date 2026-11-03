<?php

namespace App\Mail;

use App\Support\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class LeadNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{
     *     channel: string,
     *     channel_label: string,
     *     reference: string,
     *     contact_name: string,
     *     email: string,
     *     phone?: string|null,
     *     company_name?: string|null,
     *     submitted_at: string,
     *     rows: list<array{label: string, value: string}>,
     *     admin_url?: string|null
     * }  $payload
     */
    public function __construct(
        public array $payload,
        public string $audience = 'customer', // customer|internal
    ) {}

    public function envelope(): Envelope
    {
        $label = $this->payload['channel_label'];
        $ref = $this->payload['reference'];

        $isCareer = ($this->payload['channel'] ?? '') === 'career';
        $isFranchise = ($this->payload['channel'] ?? '') === 'franchise';

        if ($this->audience === 'internal') {
            $subject = match (true) {
                $isCareer => "[Job application] {$ref}",
                $isFranchise => "[Franchise application] {$ref}",
                default => "[Lead] {$label} — {$ref}",
            };
        } else {
            $subject = match (true) {
                $isCareer => "We've received your application — {$ref}",
                $isFranchise => "We've received your franchise application — {$ref}",
                default => "We've received your {$label} request — {$ref}",
            };
        }

        return new Envelope(
            from: new Address(
                config('mail.from.address', Company::EMAIL_SUPPORT),
                config('mail.from.name', Company::NAME)
            ),
            subject: $subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            html: 'emails.lead-notification',
            with: [
                'payload' => $this->payload,
                'audience' => $this->audience,
                'company' => Company::class,
            ],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        if ($this->audience !== 'internal') {
            return [];
        }

        $path = $this->payload['attachment_path'] ?? null;
        if (! filled($path) || ! Storage::disk('local')->exists($path)) {
            return [];
        }

        $name = $this->payload['attachment_name'] ?? basename((string) $path);

        return [
            Attachment::fromStorageDisk('local', (string) $path)->as((string) $name),
        ];
    }
}
