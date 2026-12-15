<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Testy registrace: úspěšná registrace, duplicitní e-mail, plná kapacita, validace e-mailu a zbývající kapacita. */
class RegistrationTest extends TestCase
{
    // Před každým testem se databáze vytvoří znovu (čistá in-memory SQLite)
    use RefreshDatabase;

    public function test_visitor_can_register(): void
    {
        $event = Event::factory()->create(['capacity' => 2]);

        $this->post(route('registrations.store', $event), ['name' => 'Jan Novak', 'email' => 'jan@example.com'])
            ->assertRedirect(route('events.show', $event));

        $this->assertDatabaseHas('registrations', ['event_id' => $event->id, 'email' => 'jan@example.com']);
        $this->assertSame(1, $event->remainingCapacity());
    }

    public function test_duplicate_email_on_same_event_is_rejected(): void
    {
        $event = Event::factory()->create(['capacity' => 10]);
        Registration::factory()->create(['event_id' => $event->id, 'email' => 'jan@example.com']);

        $this->post(route('registrations.store', $event), ['name' => 'Jan', 'email' => 'JAN@example.com'])
            ->assertSessionHasErrors('email');

        $this->assertSame(1, $event->registrations()->count());
    }

    public function test_same_email_can_register_to_different_events(): void
    {
        $a = Event::factory()->create();
        $b = Event::factory()->create();

        $this->post(route('registrations.store', $a), ['name' => 'Jan', 'email' => 'jan@example.com'])->assertSessionDoesntHaveErrors();
        $this->post(route('registrations.store', $b), ['name' => 'Jan', 'email' => 'jan@example.com'])->assertSessionDoesntHaveErrors();

        $this->assertDatabaseCount('registrations', 2);
    }

    public function test_full_event_rejects_registration_and_closes_form(): void
    {
        $event = Event::factory()->create(['capacity' => 1]);
        Registration::factory()->create(['event_id' => $event->id]);

        $this->post(route('registrations.store', $event), ['name' => 'Petr', 'email' => 'petr@example.com'])
            ->assertSessionHasErrors('registration');

        $this->assertSame(1, $event->registrations()->count());
        $this->assertTrue($event->fresh()->isFull());

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('registrace je uzavřena')
            ->assertDontSee('Registrovat se');
    }

    public function test_registration_validates_email_and_name(): void
    {
        $event = Event::factory()->create();

        $this->post(route('registrations.store', $event), ['name' => '', 'email' => 'neplatny'])
            ->assertSessionHasErrors(['name', 'email']);
    }

    public function test_cannot_register_to_past_event(): void
    {
        $event = Event::factory()->past()->create();

        $this->post(route('registrations.store', $event), ['name' => 'Jan', 'email' => 'jan@example.com'])
            ->assertSessionHasErrors('registration');
    }

    public function test_remaining_capacity_is_displayed(): void
    {
        $event = Event::factory()->create(['capacity' => 5]);
        Registration::factory()->count(2)->create(['event_id' => $event->id]);

        $this->get(route('events.show', $event))->assertSee('Zbývá 3 místa');
    }

    public function test_email_without_domain_is_rejected(): void
    {
        $event = Event::factory()->create();

        $this->post(route('registrations.store', $event), ['name' => 'Jan', 'email' => 'jan@localhost'])
            ->assertSessionHasErrors('email');
    }
}
