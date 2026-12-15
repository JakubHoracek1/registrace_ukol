# Akce a registrace účastníků

Laravel aplikace – katalog akcí s registracemi návštěvníků.

## Funkce
- CRUD akcí (`/events`, správa všech akcí na `/events/manage`) – Event: `title`, `location`, `starts_at`, `capacity`, `published`
- Veřejný seznam pouze publikovaných budoucích akcí (`/`) s filtrem podle měsíce a místa
- Detail akce s registrační formulářem (`/events/{id}`) – Registration: `event_id`, `name`, `email`, `registered_at`
- Zobrazení zbývající kapacity, po naplnění se registrace uzavře
- Validace: název a místo povinné, kapacita ≥ 1, platný e-mail, unikátní e-mail na akci (DB unique index + validace)
- Responzivní Blade komponenta karty akce: `resources/views/components/event-card.blade.php`

## Spuštění
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```
Aplikace běží na http://localhost:8000.

## Testy
```bash
php artisan test
```
Testy pokrývají neveřejnou akci, duplicitu e-mailu, plnou kapacitu, validaci a filtr.
