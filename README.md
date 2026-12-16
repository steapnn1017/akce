# Akce a registrace účastníků

Školní Laravel aplikace: katalog akcí, registrace návštěvníků, kontrola kapacity a filtr podle měsíce a místa.

## Spuštění

```bash
composer install
composer setup                    # .env, klíč, SQLite databáze a ukázková data
php artisan serve --port=8030     # pak otevři http://127.0.0.1:8030
php artisan test                  # 7 testů
```

## Kde co je

| Soubor | Co dělá |
|---|---|
| `database/migrations/…create_akce_tables.php` | tabulky `events` a `registrations` (unikátní dvojice event_id + email) |
| `app/Models/Event.php` | akce, `scopePublic()` (publikované budoucí), `freeSpots()`, `isFull()` |
| `app/Models/Registration.php` | registrace |
| `database/factories/EventFactory.php` | náhodné akce pro seeder a testy |
| `database/seeders/DatabaseSeeder.php` | ukázková data (plná, skrytá i proběhlá akce) |
| `routes/web.php` | `/` program, `Route::resource('events')` CRUD, `POST /events/{id}/register` |
| `app/Http/Controllers/EventController.php` | veškerá logika: filtr, CRUD, validace, registrace a kapacita |
| `resources/views/layout.blade.php` | kostra stránky + CSS |
| `resources/views/components/event-card.blade.php` | responzivní karta akce `<x-event-card :event="$event" />` |
| `resources/views/home.blade.php` | veřejný program s filtrem |
| `resources/views/events.blade.php` | správa (tabulka všech akcí) |
| `resources/views/event.blade.php` | detail + registrační formulář |
| `resources/views/event-form.blade.php` | formulář nové akce i úpravy |
| `tests/AkceTest.php` | testy: vytvoření, validace, neveřejná akce, duplicita e-mailu, neplatný e-mail, plná kapacita, filtr |

## Pravidla

- Název a místo jsou povinné, kapacita je aspoň 1 (a nejde snížit pod počet registrovaných).
- E-mail musí být platný a na jednu akci jen jednou. Převádí se na malá písmena, takže `JAN@x.cz` = `jan@x.cz`.
- Na skrytou nebo proběhlou akci se registrovat nejde (404), na plnou akci taky ne.

`composer.json` neumí komentáře: `require` = Laravel, `require-dev` = PHPUnit a nástroje na testy, skript `setup` připraví databázi.
