<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testy CRUD akcí a validace (povinný název a místo, kapacita nejméně 1). */
class EventCrudTest extends TestCase
{
    // Před každým testem se databáze vytvoří znovu (čistá in-memory SQLite)
    use RefreshDatabase;

    private function validData(array $override = []): array
    {
        return array_merge([
            'title' => 'Nova akce',
            'location' => 'Praha',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'capacity' => 10,
            'published' => '1',
        ], $override);
    }

    public function test_can_create_event(): void
    {
        $this->post(route('events.store'), $this->validData())->assertRedirect();

        $this->assertDatabaseHas('events', ['title' => 'Nova akce', 'location' => 'Praha', 'capacity' => 10, 'published' => true]);
    }

    public function test_title_and_location_are_required(): void
    {
        $this->post(route('events.store'), $this->validData(['title' => '', 'location' => '']))
            ->assertSessionHasErrors(['title', 'location']);
    }

    public function test_capacity_must_be_at_least_one(): void
    {
        $this->post(route('events.store'), $this->validData(['capacity' => 0]))->assertSessionHasErrors('capacity');
        $this->assertDatabaseCount('events', 0);
    }

    public function test_can_update_and_delete_event(): void
    {
        $event = Event::factory()->create();

        $this->put(route('events.update', $event), $this->validData(['title' => 'Zmeneno']))->assertRedirect();
        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Zmeneno']);

        $this->delete(route('events.destroy', $event))->assertRedirect(route('events.manage'));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_admin_pages_render(): void
    {
        $event = Event::factory()->create();

        $this->get(route('events.manage'))->assertOk();
        $this->get(route('events.index'))->assertOk();
        $this->get(route('events.create'))->assertOk();
        $this->get(route('events.show', $event))->assertOk();
        $this->get(route('events.edit', $event))->assertOk();
    }
}
