<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Seeder;

/** Naplní databázi ukázkovými akcemi (budoucí, neveřejná, proběhlá, plná) a registracemi. */
class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            ['Laravel Meetup', 'Praha', '+5 days', 30, true],
            ['Workshop: Testování v PHP', 'Brno', '+12 days', 15, true],
            ['Konference WebDev', 'Praha', '+1 month', 200, true],
            ['Hackathon', 'Ostrava', '+2 months', 50, true],
            ['Malý networking večer', 'Brno', '+8 days', 3, true],
            ['Připravovaná akce (koncept)', 'Plzeň', '+3 weeks', 20, false],
            ['Loňský ročník', 'Praha', '-2 months', 40, true],
        ];

        foreach ($events as [$title, $location, $when, $capacity, $published]) {
            Event::create([
                'title' => $title,
                'location' => $location,
                'starts_at' => now()->modify($when)->setTime(18, 0),
                'capacity' => $capacity,
                'published' => $published,
            ]);
        }

        // Akce, která je už plná, a jedna s několika registracemi.
        $full = Event::where('title', 'Malý networking večer')->first();
        Registration::factory()->count($full->capacity)->create(['event_id' => $full->id]);

        $meetup = Event::where('title', 'Laravel Meetup')->first();
        Registration::factory()->count(12)->create(['event_id' => $meetup->id]);
    }
}
