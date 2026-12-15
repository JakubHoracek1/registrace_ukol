{{-- Společný formulář pro vytvoření i úpravu akce. old() vrací zpět zadané hodnoty po chybě validace. --}}
@csrf
<div class="field">
    <label for="title">Název</label>
    <input type="text" id="title" name="title" value="{{ old('title', $event->title) }}" required>
    @error('title') <div class="error">{{ $message }}</div> @enderror
</div>
<div class="field">
    <label for="location">Místo</label>
    <input type="text" id="location" name="location" value="{{ old('location', $event->location) }}" required>
    @error('location') <div class="error">{{ $message }}</div> @enderror
</div>
<div class="field">
    <label for="starts_at">Začátek</label>
    <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required>
    @error('starts_at') <div class="error">{{ $message }}</div> @enderror
</div>
<div class="field">
    <label for="capacity">Kapacita</label>
    <input type="number" id="capacity" name="capacity" min="1" value="{{ old('capacity', $event->capacity) }}" required>
    @error('capacity') <div class="error">{{ $message }}</div> @enderror
</div>
<div class="check">
    <input type="checkbox" id="published" name="published" value="1" @checked(old('published', $event->published))>
    <label for="published">Publikovat ve veřejném programu</label>
</div>
<div class="actions">
    <button class="btn" type="submit">Uložit</button>
    <a class="btn ghost" href="{{ route('events.manage') }}">Zrušit</a>
</div>
