<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: se il campo nascosto "website" è compilato è un bot
        if ($request->filled('website')) {
            return redirect()->route('contatti')
                ->with('success', 'Grazie! Il tuo messaggio è stato inviato.');
        }

        $validated = $request->validate([
            'name'    => 'required|string|min:2|max:255',
            'email'   => 'required|email:rfc,dns|max:255',
            'phone'   => ['nullable', 'string', 'max:30', 'regex:/^[\d\s\+\-\(\)\.]+$/'],
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10|max:5000',
        ], [
            'name.required'    => 'Il nome è obbligatorio.',
            'name.min'         => 'Il nome deve essere di almeno 2 caratteri.',
            'email.required'   => "L'email è obbligatoria.",
            'email.email'      => 'Inserisci un indirizzo email valido.',
            'phone.regex'      => 'Il numero di telefono contiene caratteri non validi.',
            'subject.required' => "L'oggetto è obbligatorio.",
            'message.required' => 'Il messaggio è obbligatorio.',
            'message.min'      => 'Il messaggio deve essere di almeno 10 caratteri.',
        ]);

        // Sanitizza: rimuovi qualsiasi tag HTML dai campi testo
        $validated['name']    = strip_tags($validated['name']);
        $validated['subject'] = strip_tags($validated['subject']);
        $validated['message'] = strip_tags($validated['message']);
        if (isset($validated['phone'])) {
            $validated['phone'] = strip_tags($validated['phone']);
        }

        // Salva nel database
        ContactMessage::create($validated);

        // Invia email di notifica all'agriturismo
        try {
            Mail::to(config('mail.notification_address', 'leanzaturismorurale@gmail.com'))
                ->send(new ContactMessageMail($validated));
        } catch (\Exception $e) {
            Log::error('Invio email contatto fallito: ' . $e->getMessage());
        }

        return redirect()->route('contatti')
            ->with('success', 'Grazie! Il tuo messaggio è stato inviato. Ti risponderemo al più presto.');
    }
}
