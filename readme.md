![Symfony MVC](https://symfony.com/data/logos/symfony_logo_7_1_1.svg)

# Min Symfony MVC-webbplats

En me-sida byggd med Symfony 7.3, MVC-mönster och Twig. Innehåller controllers för presentation, redovisningar, API och dynamiska sidor.

## Features

- Startsida med presentation
- Om-sida med kursinfo
- Redovisningssidor
- Lucky-sida med slumpnummer
- API med `/api/quote` (JSON)

## Installation & Start

1. **Kloning:**

    ```bash
    git clone https://github.com/DITT-ANVANDARNAMN/DITT-REPO.git
    cd DITT-REPO
    ```

2. **Installera beroenden:**

    ```bash
    composer install
    ```

3. **Starta servern:**

    ```bash
    symfony server:start
    ```

4. **Öppna i webbläsare:**
   [http://localhost:8000](http://localhost:8000)

## API

- `/api/` — API-dokumentation (HTML)
- `/api/quote` — Dagens citat (JSON)

## License

MIT
