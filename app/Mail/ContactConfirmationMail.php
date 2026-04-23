<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contact;

    public function __construct($contact)
    {
        $this->contact = $contact;
    }

    public function build()
    {
        $contact = $this->contact;

        $html = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>We received your enquiry</title></head><body style="margin:0; padding:24px; background:#f7f6f2; font-family:\'DM Sans\', Arial, sans-serif; color:#1e2a38;"><div style="max-width:620px; margin:0 auto; background:#ffffff; border:1px solid rgba(9,46,83,.10); border-radius:18px; overflow:hidden;"><div style="padding:28px 28px 20px; background:linear-gradient(160deg, rgba(9,46,83,.96), rgba(13,61,110,.88)); color:#e3dfd3;"><div style="display:inline-block; padding:8px 14px; border-radius:999px; background:rgba(255,255,255,.09); border:1px solid rgba(255,255,255,.16); font-size:12px; font-weight:700; letter-spacing:.3px; text-transform:uppercase;">Namma Advocate</div><h1 style="margin:18px 0 10px; font-family:\'Cormorant Garamond\', Georgia, serif; font-size:36px; line-height:1.05; font-weight:700; color:#e3dfd3;">We received your enquiry</h1><p style="margin:0; font-size:14px; line-height:1.8; color:rgba(227,223,211,.84);">Thank you for reaching out. Our team will review your message and get back to you shortly.</p></div><div style="padding:28px;"><p style="margin:0 0 12px; font-size:14px; line-height:1.8; color:#6b7a8d;">Hello '
            . e($contact->name)
            . ',</p><p style="margin:0 0 18px; font-size:14px; line-height:1.8; color:#6b7a8d;">We have received your enquiry successfully. Here is a quick summary of the details you shared with us.</p><div style="margin:0 0 20px; padding:20px; border:1px solid rgba(9,46,83,.10); border-radius:14px; background:#f7f6f2;"><p style="margin:0 0 10px; font-size:14px; line-height:1.8; color:#1e2a38;"><strong>Topic:</strong> '
            . e($contact->topic)
            . '</p><p style="margin:0 0 10px; font-size:14px; line-height:1.8; color:#1e2a38;"><strong>Email:</strong> '
            . e($contact->email)
            . '</p><p style="margin:0 0 10px; font-size:14px; line-height:1.8; color:#1e2a38;"><strong>Phone:</strong> '
            . e($contact->phone)
            . '</p><p style="margin:0; font-size:14px; line-height:1.8; color:#1e2a38;"><strong>Message:</strong><br>'
            . nl2br(e($contact->message))
            . '</p></div><p style="margin:0 0 10px; font-size:14px; line-height:1.8; color:#6b7a8d;">If you would like to add anything else, you can reply to this email.</p><p style="margin:0; font-size:13px; line-height:1.8; color:#6b7a8d;">Team Namma Advocate</p></div></div></body></html>';

        return $this->subject('We received your enquiry')
            ->html($html);
    }
}
