<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Registrace návštěvníka na akci z detailu akce.
 */
class RegistrationController extends Controller
{
    /**
     * Postup: 1) nepublikovaná akce → 404, 2) validace jména a e-mailu (včetně unikátnosti na akci),
     * 3) kontrola, že akce ještě neproběhla, 4) v transakci kontrola kapacity a uložení.
     */
    public function store(Request $request, Event $event): RedirectResponse
    {
        abort_unless($event->published, 404);

        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        // Validace; unique pravidlo hlídá e-mail pouze v rámci této akce (where event_id)
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'email:rfc', 'max:255', 'regex:/@[^@\s]+\.[^@\s]+$/',
                Rule::unique('registrations', 'email')->where('event_id', $event->id),
            ],
        ], [
            'name.required' => 'Jméno je povinné.',
            'email.required' => 'E-mail je povinný.',
            'email.email' => 'Zadejte platný e-mail.',
            'email.regex' => 'Zadejte platný e-mail.',
            'email.unique' => 'Tento e-mail je na tuto akci již registrován.',
        ]);

        if (! $event->isUpcoming()) {
            throw ValidationException::withMessages(['registration' => 'Tato akce již proběhla.']);
        }

        try {
            // Transakce + zamčení řádku akce (lockForUpdate): dvě souběžné registrace nepřekročí kapacitu
            DB::transaction(function () use ($event, $data) {
                // Zamknutí řádku akce, aby souběžné registrace nepřekročily kapacitu.
                $locked = Event::whereKey($event->id)->lockForUpdate()->firstOrFail();

                if ($locked->isFull()) {
                    throw ValidationException::withMessages(['registration' => 'Kapacita akce je již naplněna.']);
                }

                Registration::create([
                    'event_id' => $locked->id,
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'registered_at' => now(),
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'Tento e-mail je na tuto akci již registrován.']);
        }

        return redirect()->route('events.show', $event)->with('status', 'Registrace proběhla úspěšně. Děkujeme!');
    }
}
