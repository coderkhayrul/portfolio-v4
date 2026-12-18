<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class CustomerEmailMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $emailSubject,
        public readonly string $bodyText,
        public readonly ?string $recipientName = null,
        public readonly ?string $quotedOriginal = null,
        public readonly ?string $attachmentPath = null,
        public readonly ?string $replyToEmail = null,
    ) {}

    public function envelope(): Envelope
    {
        $replyTo = $this->replyToEmail
            ? [new Address($this->replyToEmail, (string) config('mail.from.name', 'Khayrul Islam Shanto'))]
            : [];

        return new Envelope(
            subject: $this->emailSubject,
            replyTo: $replyTo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.customer-email',
            with: [
                'emailSubject' => $this->emailSubject,
                'bodyText' => $this->bodyText,
                'recipientName' => $this->recipientName,
                'quotedOriginal' => $this->quotedOriginal,
            ],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        if (empty($this->attachmentPath)) {
            return [];
        }

        if (Storage::disk('local')->exists($this->attachmentPath)) {
            return [Attachment::fromStorageDisk('local', $this->attachmentPath)];
        }

        $relative = str_starts_with($this->attachmentPath, 'storage/')
            ? substr($this->attachmentPath, strlen('storage/'))
            : $this->attachmentPath;

        if (Storage::disk('public')->exists($relative)) {
            return [Attachment::fromStorageDisk('public', $relative)];
        }

        $fullPath = public_path(ltrim($this->attachmentPath, '/'));
        if (is_file($fullPath)) {
            return [Attachment::fromPath($fullPath)];
        }

        return [];
    }
}
