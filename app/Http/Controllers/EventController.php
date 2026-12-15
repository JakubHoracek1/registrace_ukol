<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Kontroler akcí – resource kontroler (index, create, store, show, edit, update, destroy)
 * + metoda manage() pro přehled všech akcí ve správě.
 */
class EventController extends Controller
{
    /** Veřejný seznam publikovaných budoucích akcí s filtrem měsíce a místa. */
    public function index(Request $request): View
    {
        $month = $request->query('month');
        $location = $request->query('location');
        $month = is_string($month) ? $month : null;
        $location = is_string($location) ? $location : null;

        $events = Event::publicUpcoming()
            ->filter($month, $location)
            ->withCount('registrations')
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        $locations = Event::publicUpcoming()->distinct()->orderBy('location')->pluck('location');

        return view('events.index', compact('events', 'locations', 'month', 'location'));
    }

    /** Správa: všechny akce včetně nepublikovaných a proběhlých. */
    public function manage(): View
    {
        $events = Event::withCount('registrations')->orderByDesc('starts_at')->paginate(15);

        return view('events.manage', compact('events'));
    }

    /** Formulář pro novou akci (výchozí hodnoty: kapacita 20, publikováno). */
    public function create(): View
    {
        return view('events.create', ['event' => new Event(['capacity' => 20, 'published' => true])]);
    }

    /** Uložení nové akce – validaci provede EventRequest. */
    public function store(EventRequest $request): RedirectResponse
    {
        Event::create($request->validated());

        return redirect()->route('events.manage')->with('status', 'Akce byla vytvořena.');
    }

    /** Detail akce s registrací; nepublikovaná akce veřejně neexistuje. */
    public function show(Event $event): View
    {
        abort_unless($event->published, 404);

        return view('events.show', compact('event'));
    }

    /** Formulář úpravy + seznam registrací akce. */
    public function edit(Event $event): View
    {
        $event->load('registrations');

        return view('events.edit', compact('event'));
    }

    /** Úprava akce. Kapacitu nelze snížit pod počet existujících registrací. */
    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $count = $event->registrations()->count();

        if ($request->integer('capacity') < $count) {
            return back()->withInput()->withErrors([
                'capacity' => "Kapacita nesmí být menší než počet stávajících registrací ($count).",
            ]);
        }

        $event->update($request->validated());

        return redirect()->route('events.manage')->with('status', 'Akce byla upravena.');
    }

    /** Smazání akce (registrace se smažou kaskádou v databázi). */
    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('events.manage')->with('status', 'Akce byla smazána.');
    }
}
