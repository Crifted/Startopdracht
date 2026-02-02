# Installatie en gebruik

## Vereisten
- PHP 8.1+ met PDO MySQL
- MySQL server

## Installatie (lokaal)
1. Maak een database aan: `startopdracht_takenplanner`.
2. Importeer `docs/schema.sql`.
3. Controleer `config/database.php` en pas gebruikersnaam/wachtwoord aan.

## Starten
Gebruik de PHP built-in server vanuit de projectmap:

```
php -S localhost:8000 -t public
```

Open daarna `http://localhost:8000` in de browser.

## Gebruik
- Overzicht: alle taken bekijken.
- Nieuwe taak: taak aanmaken via de knop "Nieuwe taak".
- Bewerken/verwijderen: via de acties in de tabel.
- Filter/zoek: bovenaan in het overzicht.
