<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    /**
     * Handles the template's AJAX contact forms (jquery.form -> JSON).
     * The response keeps the original shape: {"status": "true|false", "message": "<html>"}.
     */
    public function send(Request $request): JsonResponse
    {
        // Honeypot field (must stay empty)
        if ($request->filled('form_botcheck')) {
            return $this->reply(false, 'Bot <strong>Detected</strong>.! Clean yourself Botster.!');
        }

        $data = $request->validate([
            'form_name'    => ['required', 'string', 'max:150'],
            'form_email'   => ['required', 'email', 'max:150'],
            'form_subject' => ['nullable', 'string', 'max:200'],
            'form_phone'   => ['nullable', 'string', 'max:50'],
            'form_company' => ['nullable', 'string', 'max:150'],
            'form_address' => ['nullable', 'string', 'max:250'],
            'form_message' => ['nullable', 'string', 'max:5000'],
        ]);

        // Always keep a copy in the admin panel (Enquiries)
        Enquiry::create([
            'name' => $data['form_name'],
            'email' => $data['form_email'],
            'phone' => $data['form_phone'] ?? null,
            'subject' => $data['form_subject'] ?? null,
            'message' => $data['form_message'] ?? null,
        ]);

        // E-mail notification is best-effort: a mail error must not lose the enquiry
        try {
            Mail::to(config('electrica.contact_to'))->send(
                new ContactMessage($data, (string) $request->headers->get('referer'))
            );
        } catch (Throwable $e) {
            report($e);
        }

        return $this->reply(true, 'We have <strong>successfully</strong> received your Message and will get Back to you as soon as possible.');
    }

    private function reply(bool $ok, string $message): JsonResponse
    {
        return response()->json(['message' => $message, 'status' => $ok ? 'true' : 'false']);
    }
}
