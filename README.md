# TaskFlow CRM — System Zarządzania Zgłoszeniami

Aplikacja webowa typu ticket / mini-CRM stworzona w ramach portfolio pod kątem praktyk Full Stack (PHP). Projekt odwzorowuje obsługę zgłoszeń klientów/pracowników z filtrowaniem statusów, zmianą statusu w czasie rzeczywistym bez przeładowania strony oraz usuwaniem rekordów.

## Podgląd aplikacji

![Podgląd aplikacji TaskFlow CRM](docs/preview.png)

## Technologie i architektura

- **Backend:** PHP 8.2 (OOP, PDO z przygotowanymi zapytaniami / prepared statements, JSON API endpoint `public/api/tickets.php`)
- **Baza danych:** MySQL 8.0 (`users`, `tickets` z relacją klucza obcego i inicjalizacją przez `database/schema.sql`)
- **Frontend:** HTML5, CSS3, Vanilla JavaScript (`Fetch API`, dynamiczna aktualizacja UI i powiadomienia)
- **Środowisko:** Docker, Docker Compose (z `healthcheck` dla bazy danych) oraz Git

## Szybkie uruchomienie lokalne

1. Sklonuj repozytorium:
   ```bash
   git clone https://github.com/DenysPavlenko1213/TaskFlow-CRM.git
   cd TaskFlow-CRM