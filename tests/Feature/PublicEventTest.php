<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testy veřejné části: viditelnost akcí (publikované/budoucí), 404 u neveřejné akce a filtr měsíce a místa. */
class PublicEventTest extends TestCase
{
    // Před každým testem se databáze vytvoří znovu (čistá in-memory SQLite)
    use RefreshDatabase;

    public function test_public_list_shows_only_published_future_events(): void
    {
        Event::factory()->create(['title' => 'Viditelna akce']);
        Event::factory()->unpublished()->create(['title' => 'Neverejna akce']);
        Event::factory()->past()->create(['title' => 'Probehla akce']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Viditelna akce')
            ->assertDontSee('Neverejna akce')
            ->assertDontSee('Probehla akce');
    }

    public function test_unpublished_event_detail_is_not_found(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->get(route('events.show', $event))->assertNotFound();
    }

    public function test_cannot_register_to_unpublished_event(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->post(route('registrations.store', $event), ['name' => 'Jan', 'email' => 'jan@example.com'])
            ->assertNotFound();

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_filter_by_month_and_location(): void
    {
        Event::factory()->create(['title' => 'Praha leden', 'location' => 'Praha', 'starts_at' => now()->addYear()->startOfYear()->addDays(10)]);
        Event::factory()->create(['title' => 'Brno leden', 'location' => 'Brno', 'starts_at' => now()->addYear()->startOfYear()->addDays(12)]);
        Event::factory()->create(['title' => 'Praha unor', 'location' => 'Praha', 'starts_at' => now()->addYear()->startOfYear()->addMonth()->addDays(3)]);

        $month = now()->addYear()->startOfYear()->format('Y-m');

        $this->get('/?month='.$month.'&location=Praha')
            ->assertSee('Praha leden')
            ->assertDontSee('Brno leden')
            ->assertDontSee('Praha unor');
    }
}
