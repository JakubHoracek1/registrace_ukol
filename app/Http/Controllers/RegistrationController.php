<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Registrace návštěvníka na akci z detailu akce. */
class RegistrationController extends Controller
{
    public function store(Request $request, Event $event)
    {
        // Neveřejná akce neexistuje (404)
        abort_unless($event->published, 404);

        // Validace: jméno povinné, e-mail platný a na této akci ještě nepoužitý
        $data = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('registrations', 'email')->where('event_id', $event->id),
            ],
        ], [
            'name.required' => 'Jméno je povinné.',
            'email.required' => 'E-mail je povinný.',
            'email.email' => 'Zadejte platný e-mail.',
            'email.unique' => 'Tento e-mail je na tuto akci již registrován.',
        ]);

        // Akce, která už proběhla, nebo je plná, nepřijímá registrace
        if (! $event->isUpcoming()) {
            throw ValidationException::withMessages(['registration' => 'Tato akce již proběhla.']);
        }
        if ($event->isFull()) {
            throw ValidationException::withMessages(['registration' => 'Kapacita akce je již naplněna.']);
        }

        // Uložení registrace
        Registration::create([
            'event_id' => $event->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'registered_at' => now(),
        ]);

        return redirect()->route('events.show', $event)->with('status', 'Registrace proběhla úspěšně. Děkujeme!');
    }
}
