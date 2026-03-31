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
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:30',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ], [
            'name.required'    => 'Il nome è obbligatorio.',
            'email.required'   => 'L\'email è obbligatoria.',
            'email.email'      => 'Inserisci un indirizzo email valido.',
            'subject.required' => 'L\'oggetto è obbligatorio.',
            'message.required' => 'Il messaggio è obbligatorio.',
        ]);

        // Salva nel database
        ContactMessage::create($validated);

        // Invia email di notifica all'agriturismo
        try {
            Mail::to(config('mail.notification_address', 'leanzaturismorurale@gmail.com'))
                ->send(new ContactMessageMail($validated));
        } catch (\Exception $e) {
            // L'email fallisce silenziosamente — il messaggio è già salvato nel DB
            Log::error('Invio email contatto fallito: ' . $e->getMessage());
        }

        return redirect()->route('contatti')
            ->with('success', 'Grazie! Il tuo messaggio è stato inviato. Ti risponderemo al più presto.');
    }
}
